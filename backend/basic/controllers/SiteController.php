<?php

namespace app\controllers;

use app\models\Log;
use app\models\ShortUrl;
use app\services\urlShortener\UrlShortener;
use app\services\urlShortener\UrlValidator;
use app\services\urlShortener\UrlWebAvailabilityChecker;
use Qrc\QrCode;
use Qrc\Renderer\PngRenderer;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class SiteController extends Controller
{
    public function actionIndex()
    {
        $this->response->format = Response::FORMAT_RAW;

        if ($this->request->isPost && $this->request->isAjax) {

            /**
             * Оркестр надо выносить отдельно, но в данном случае нет необходимости
             */

            if (!$url = $this->request->post('url')) {
                return '';
            }

            $url = trim($url);

            $validator = new UrlValidator();
            if (!$validator->validate($url)) {
                return $validator->getError();
            }

            $available = new UrlWebAvailabilityChecker();
            if (!$available->check($url)) {
                return $available->getError();
            }

            $shortService = new UrlShortener();
            $newShort = $shortService->getShort($url);
            $newUrlWithDomain = $shortService->render($newShort);

            //с репозиториями не будем заморачиваться
            $new = new ShortUrl;
            $new->original = $url;
            $new->short = $newShort;
            $new->save();

            $renderer = new PngRenderer();
            $qr = QrCode::newInstance($renderer)
                ->setData($newUrlWithDomain)
                ->render()
                ->toHtml(false);

            return $this->renderPartial('_ajax_part', [
                'url' => $newUrlWithDomain,
                'qr' => $qr
            ]);
        }

        return $this->render(
            'index', [
                'links' => ShortUrl::find()
                    ->urlWithLogCount()
                    ->queryAll()
            ]
        );
    }

    public function actionRedirect(string $shortLink)
    {
        $link = ShortUrl::find()
            ->filterByShortLink($shortLink)
            ->one();

        if (!$link) {
            throw new NotFoundHttpException();
        }

        Log::create($link->id, $this->request->getUserIP());
        
        $this->redirect($link->original);
    }
}
