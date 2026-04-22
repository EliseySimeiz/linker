<?php

namespace app\models;

use app\models\query\LogQuery;

/**
 * This is the model class for table "log".
 *
 * @property int $id
 * @property int|null $short_url_id
 * @property string $date
 * @property string $ip
 *
 * @property ShortUrl $shortUrl
 */
class Log extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'log';
    }

    public function behaviors()
    {
        return [
            [
                'class' => 'yii\behaviors\TimestampBehavior',
                'createdAtAttribute' => 'date',
                'updatedAtAttribute' => false,
                'value' => function () {
                    return date('Y-m-d H:i:s');
                },
            ],
        ];
    }

    public function rules()
    {
        return [
            [['short_url_id'], 'default', 'value' => null],
            [['short_url_id'], 'integer'],
            [['ip'], 'required'],
            [['ip'], 'string', 'max' => 255],
            [['short_url_id'], 'exist', 'skipOnError' => true, 'targetClass' => ShortUrl::class, 'targetAttribute' => ['short_url_id' => 'id']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'short_url_id' => 'Short Url ID',
            'date' => 'Date',
            'ip' => 'Ip',
        ];
    }

    public function getShortUrl()
    {
        return $this->hasOne(ShortUrl::class, ['id' => 'short_url_id']);
    }

    public static function find()
    {
        return new LogQuery(get_called_class());
    }

    public static function create(int $id, string $ip): self
    {
        $log = new self;
        $log->short_url_id = $id;
        $log->ip = $ip;
        $log->save();

        return $log;
    }
}
