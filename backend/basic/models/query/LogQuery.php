<?php

namespace app\models\query;

use app\models\Log;

/**
 * This is the ActiveQuery class for [[\app\models\Log]].
 *
 * @see \app\models\Log
 */
class LogQuery extends \yii\db\ActiveQuery
{
    public function filterByShortLinkId(int $id)
    {
        return $this->andWhere([Log::tableName() . '.short_link_id' => $id]);
    }
}
