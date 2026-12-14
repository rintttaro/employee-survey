<?php

namespace app\models;

use yii\db\ActiveRecord;

class Question extends ActiveRecord
{
    public $options = '';

    public static function tableName()
    {
        return '{{%questions}}';
    }

    public function rules()
    {
        return [
            [['survey_id', 'question_text', 'type'], 'required',
                'message' => 'Заполните это поле.'],

            [['survey_id'], 'integer'],

            [['question_text'], 'string'],

            [['options'], 'string'],

            [
                ['type'],
                'in',
                'range' => ['scale', 'single_choice', 'text'],
                'message' => 'Выберите тип вопроса из списка.',
            ],

            [['options'], 'validateOptions', 'skipOnEmpty' => false],
        ];
    }

    public function attributeLabels()
    {
        return [
            'survey_id' => 'Опрос',
            'question_text' => 'Текст вопроса',
            'type' => 'Тип вопроса',
            'options' => 'Варианты ответа',
        ];
    }

    public function validateOptions($attribute)
    {
        if ($this->type !== 'single_choice') {
            return;
        }

        $options = $this->getOptionsFromText();

        if (count($options) < 2) {
            $this->addError(
                $attribute,
                'Добавьте не менее двух вариантов ответа, каждый с новой строки.'
            );

            return;
        }

        if (count($options) !== count(array_unique($options))) {
            $this->addError(
                $attribute,
                'Варианты ответа не должны повторяться.'
            );
        }
    }

    private function getOptionsFromText()
    {
        $options = preg_split('/\R/u', (string) $this->options);

        $options = array_map('trim', $options);

        $options = array_filter($options, function ($option) {
            return $option !== '';
        });

        return array_values($options);
    }

    public function afterFind()
    {
        parent::afterFind();

        $options = $this->getOptionsList();

        $this->options = implode("\n", $options);
    }

    public function beforeSave($insert)
    {
        if ($this->type === 'single_choice') {
            $this->options_json = json_encode(
                $this->getOptionsFromText(),
                JSON_UNESCAPED_UNICODE
            );
        } else {
            $this->options_json = null;
        }

        return parent::beforeSave($insert);
    }

    public function getOptionsList()
    {
        $options = json_decode(
            (string) $this->options_json,
            true
        );

        return is_array($options) ? $options : [];
    }

    public function isValidAnswer($value)
    {
        if (!is_scalar($value)) {
            return false;
        }

        $value = trim((string) $value);

        if ($value === '') {
            return false;
        }

        if ($this->type === 'scale') {
            return in_array($value, ['1', '2', '3', '4', '5'], true);
        }

        if ($this->type === 'single_choice') {
            return in_array($value, $this->getOptionsList(), true);
        }

        if ($this->type === 'text') {
            return true;
        }

        return false;
    }

    public function getSurvey()
    {
        return $this->hasOne(Survey::class, [
            'id' => 'survey_id',
        ]);
    }

    public function getAnswers()
    {
        return $this->hasMany(Answer::class, [
            'question_id' => 'id',
        ]);
    }
}
