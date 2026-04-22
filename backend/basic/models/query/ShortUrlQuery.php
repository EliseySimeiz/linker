<?php

namespace app\models\query;

use app\models\ShortUrl;
use Yii;
use yii\db\Expression;
use yii\db\Query;

class ShortUrlQuery extends \yii\db\ActiveQuery
{
    public function filterByShortLink(string $short)
    {
        return $this->andWhere([ShortUrl::tableName() . '.short' => $short]);
    }

    public function urlWithLogCount()
    {
        $sql = <<<SQL
            SELECT 
                `short_url`.*,
                `stats`.`logCounter`,
                `last_log`.`ip` AS `lastIp`
            FROM `short_url`
            LEFT JOIN (
                SELECT 
                    short_url_id,
                    COUNT(*) AS logCounter,
                    MAX(date) AS last_date
                FROM `log`
                GROUP BY short_url_id
            ) `stats` ON stats.short_url_id = short_url.id
            LEFT JOIN `log` `last_log` ON 
                last_log.short_url_id = short_url.id 
                AND last_log.date = stats.last_date
SQL;

        return Yii::$app->db->createCommand($sql);
    }
}
