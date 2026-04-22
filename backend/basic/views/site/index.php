<?php

use app\assets\FrontendAsset;
use app\services\urlShortener\UrlShortener;
use yii\helpers\Html;

/** @var yii\web\View $this */

FrontendAsset::register($this);

$this->title = 'My Yii Application';
$this->params['meta_description'] = 'A high-performance PHP framework best for developing web applications. Fast, secure, and professional.';
$this->params['meta_keywords'] = 'yii, yii2, php, framework, web application, high-performance';

$js = <<<JS
    var url = $('.url-data');
    var response = $('.response-container');

    $(document).on('click', '.url-sender-button', function(){
        $.ajax({
            url: '/site/index',
            type: 'POST',
            data: {
                url: url.val()
            },
            success: function(data){
                response.html(data);
            }
        });
    });
JS;

$this->registerJs($js);


?>
<div class="main-layout">
    <div class="input-section">
        <div class="input-card p-4 p-md-5">
            <div class="row g-3 align-items-end">
                <div class="col-12 col-md-8">
                    <input type="text" class="form-control form-control-lg url-data" id="mainInput" placeholder="Например: https://yandex.ru" autocomplete="off">
                </div>
                <div class="col-12 col-md-4">
                    <button id="okButton" class="btn btn-primary btn-lg w-100 btn-ok url-sender-button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-check-lg me-1" viewBox="0 0 16 16">
                            <path d="M12.736 3.97a.733.733 0 0 1 1.047 0c.286.289.29.756.01 1.05L7.88 12.01a.733.733 0 0 1-1.065.02L3.217 8.384a.757.757 0 0 1 0-1.06.733.733 0 0 1 1.047 0l3.052 3.093 5.4-6.425z"/>
                        </svg>
                        OK
                    </button>
                </div>
                <div class="col-lg-12 response-container"></div>
            </div>
        </div>
    </div>

    <?if($links):?>
    <div class="table-section">
        <div class="container px-0 px-lg-2">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0 fw-semibold text-secondary">📋 Список записей</h5>
            </div>
            <div class="table-responsive-custom">
                <table class="table table-hover table-bordered align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Original</th>
                            <th scope="col">Short</th>
                            <th scope="col">Counter</th>
                            <th scope="col">Las Ip</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <?foreach($links as $link):?>
                            <? $renderedLink = UrlShortener::render($link['short']); ?>
                            <tr class="empty-row-placeholder">
                                <td><?= $link['original'] ?></td>
                                <td>
                                    <?=Html::a($renderedLink, $renderedLink, ['target' => '_blank']) ?>
                                </td>
                                <td><?= $link['logCounter']?></td>
                                <td><?= $link['lastIp'] ?></td>
                            </tr>
                        <?endforeach;?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?endif;?>
</div>