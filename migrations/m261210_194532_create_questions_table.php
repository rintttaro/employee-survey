<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%questions}}`.
 */
class m261210_194532_create_questions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%questions}}', [
            'id' => $this->primaryKey(),
            'survey_id' => $this->integer()->notNull(),
            'question_text' => $this->text()->notNull(),
            'type' => $this->string(30)->notNull(),
        ]);

        $this->createIndex(
            'idx-questions-survey-id',
            '{{%questions}}',
            'survey_id'
        );

        $this->addForeignKey(
            'fk-questions-survey-id',
            '{{%questions}}',
            'survey_id',
            '{{%surveys}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%questions}}');
    }
}
