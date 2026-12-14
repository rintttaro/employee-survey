<?php

use yii\db\Migration;

class m261214_101500_add_options_json_to_questions_table extends Migration
{
    public function safeUp()
    {
        $tableName = $this->db->tablePrefix . 'questions';
        $tableSchema = $this->db->getTableSchema($tableName);

        if (
            $tableSchema !== null &&
            !isset($tableSchema->columns['options_json'])
        ) {
            $this->addColumn(
                '{{%questions}}',
                'options_json',
                $this->text()->null()
            );
        }
    }

    public function safeDown()
    {
        $tableName = $this->db->tablePrefix . 'questions';
        $tableSchema = $this->db->getTableSchema($tableName);

        if (
            $tableSchema !== null &&
            isset($tableSchema->columns['options_json'])
        ) {
            $this->dropColumn('{{%questions}}', 'options_json');
        }
    }
}
