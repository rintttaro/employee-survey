<?php

namespace app\models;

use yii\db\ActiveRecord;

class Answer extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%answers}}';
    }

    public function rules()
    {
        return [
            [['user_id', 'question_id', 'answer_value'], 'required'],
            [['user_id', 'question_id', 'created_at'], 'integer'],
            [['answer_value'], 'string'],
            [['user_id', 'question_id'], 'unique', 'targetAttribute' => ['user_id', 'question_id'],],
            [['answer_value'], 'validateAnswerValue'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'user_id' => 'Пользователь',
            'question_id' => 'Вопрос',
            'answer_value' => 'Ответ',
        ];
    }

    public function validateAnswerValue($attribute)
    {
        if ($this->hasErrors()) {
            return;
        }

        $question = Question::findOne($this->question_id);

        if ($question === null) {
            $this->addError($attribute, 'Вопрос не найден.');
            return;
        }

        if ($question->type === 'scale') {
            if (
                !is_numeric($this->$attribute) ||
                $this->$attribute < 1 ||
                $this->$attribute > 5
            ) {
                $this->addError(
                    $attribute,
                    'Оценка должна быть от 1 до 5.'
                );
            }
        }
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getQuestion()
    {
        return $this->hasOne(Question::class, ['id' => 'question_id']);
    }
}
