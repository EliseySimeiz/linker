<?php

namespace tests\unit\models\query;

use app\models\Log;
use app\models\ShortUrl;

class ShortUrlQueryTest extends \Codeception\Test\Unit
{
    public function testFilterByShortLinkAddsWhereCondition()
    {
        $shortLink = 'abc123';

        $query = ShortUrl::find()->filterByShortLink($shortLink);

        verify($query->where)->equals([
            ShortUrl::tableName() . '.short' => $shortLink,
        ]);
    }

    public function testUrlWithLogCountAddsSelectAndGroupBy()
    {
        $query = ShortUrl::find()->urlWithLogCount();

        verify($query->select)->arrayHasKey('logCounter');
        verify($query->select['logCounter'])->equals('COUNT(' . Log::tableName() . '.id)');

        verify($query->select)->arrayHasKey('lastIp');
        verify($query->select['lastIp'])->instanceOf(\yii\db\Query::class);

        verify($query->groupBy)->equals([ShortUrl::tableName() . '.id']);
    }
}
