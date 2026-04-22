<?php

use yii\db\Migration;

class m260420_074305_init_db extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable(
            'short_url',
            [
                'id' => $this->primaryKey(),
                'original' => $this->string()->notNull(),
                'short' => $this->string()->notNull(),
            ]
        );

        $this->createTable(
            'log',
            [
                'id' => $this->primaryKey(),
                'short_url_id' => $this->integer(),
                'date' => $this->dateTime()->notNull()->defaultExpression('NOW()'),
                'ip' => $this->string(45)->notNull(),
            ]
        );

        $this->addForeignKey(
            'fk-log-short_url_id-short_url-id',
            'log',
            'short_url_id',
            'short_url',
            'id'
        );

        $this->createIndex(
            'idx-log-short_url_id_date_ip',
            'log',
            '`short_url_id`, `date` DESC, `ip`'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m000_init_db cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m000_init_db cannot be reverted.\n";

        return false;
    }
    */
}
