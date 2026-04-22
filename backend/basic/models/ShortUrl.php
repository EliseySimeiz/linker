<?php

namespace app\models;

use app\models\query\ShortUrlQuery;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "short_url".
 *
 * @property int $id
 * @property string $original
 * @property string $short
 *
 * @property Log[] $logs
 */
class ShortUrl extends ActiveRecord
{
    public static function tableName()
    {
        return 'short_url';
    }

    public function rules()
    {
        return [
            [['original', 'short'], 'required'],
            [['original', 'short'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'original' => 'Original',
            'short' => 'Short',
        ];
    }

    public function getLogs()
    {
        return $this->hasMany(Log::class, ['short_url_id' => 'id']);
    }

    public static function find()
    {
        return new ShortUrlQuery(get_called_class());
    }

}
