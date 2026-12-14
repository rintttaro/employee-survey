<?php

namespace app\models;

use yii\db\ActiveRecord;

class Survey extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%surveys}}';
    }

    public function rules()
    {
        return [
            [['title'], 'required'],
            [['description'], 'string'],
            [['start_date', 'end_date'], 'safe'],
            [['title'], 'string', 'max' => 255],

            [['start_date'], 'validateDateRange'],
            [['created_at', 'updated_at'], 'safe'],
        ];
    }

    public function attributeLabels()
    {
        return [
            'title' => 'Название',
            'description' => 'Описание',
            'start_date' => 'Дата начала',
            'end_date' => 'Дата окончания',
            'created_at' => 'Создан',
            'updated_at' => 'Обновлён',
        ];
    }

    public function validateDateRange($attribute, $params)
    {
        $start = $this->parseDateTime($this->start_date);
        $end = $this->parseDateTime($this->end_date);

        if ($start === false) {
            $this->addError(
                'start_date',
                'Укажите корректную дату начала.'
            );
        }

        if ($end === false) {
            $this->addError(
                'end_date',
                'Укажите корректную дату окончания.'
            );
        }

        if ($start === false || $end === false) {
            return;
        }

        $now = new \DateTime();
        $now->setTime(
            (int) $now->format('H'),
            (int) $now->format('i'),
            0
        );

        if (
            $start !== null &&
            $this->dateWasChanged('start_date', $start) &&
            $start < $now
        ) {
            $this->addError(
                'start_date',
                'Дата начала не может быть раньше текущего времени.'
            );
        }

        if (
            $end !== null &&
            $this->dateWasChanged('end_date', $end) &&
            $end < $now
        ) {
            $this->addError(
                'end_date',
                'Дата окончания не может быть в прошлом.'
            );
        }

        if (
            $start !== null &&
            $end !== null &&
            $end < $start
        ) {
            $this->addError(
                'end_date',
                'Дата окончания не может быть раньше даты начала.'
            );
        }
    }

    private function parseDateTime($value)
    {
        if ($value === null || trim((string) $value) === '') {
            return null;
        }

        $formats = [
            '!Y-m-d\TH:i',
            '!Y-m-d H:i:s',
            '!Y-m-d\TH:i:s',
        ];

        foreach ($formats as $format) {
            $date = \DateTime::createFromFormat(
                $format,
                (string) $value
            );

            $errors = \DateTime::getLastErrors();

            if (
                $date !== false &&
                (
                    $errors === false ||
                    (
                        $errors['warning_count'] === 0 &&
                        $errors['error_count'] === 0
                    )
                )
            ) {
                return $date;
            }
        }

        return false;
    }

    private function dateWasChanged($attribute, $newDate)
    {
        if ($this->isNewRecord) {
            return true;
        }

        $oldDate = $this->parseDateTime(
            $this->getOldAttribute($attribute)
        );

        if ($oldDate === false || $newDate === false) {
            return true;
        }

        if ($oldDate === null || $newDate === null) {
            return $oldDate !== $newDate;
        }

        return $oldDate->format('Y-m-d H:i')
            !== $newDate->format('Y-m-d H:i');
    }

    public function beforeSave($insert)
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        foreach (['start_date', 'end_date'] as $attribute) {
            $date = $this->parseDateTime($this->$attribute);

            if ($date instanceof \DateTime) {
                $this->$attribute = $date->format('Y-m-d H:i:s');
            } else {
                $this->$attribute = null;
            }
        }

        $now = date('Y-m-d H:i:s');

        if ($insert) {
            $this->created_at = $now;
        }

        $this->updated_at = $now;

        return true;
    }

    public function getQuestions()
    {
        return $this->hasMany(Question::class, [
            'survey_id' => 'id',
        ]);
    }

    public function getAnswers()
    {
        return $this->hasMany(Answer::class, [
            'question_id' => 'id',
        ])->via('questions');
    }

    public function isAvailable()
    {
        $now = time();

        if (
            $this->start_date !== null &&
            strtotime($this->start_date) > $now
        ) {
            return false;
        }

        if (
            $this->end_date !== null &&
            strtotime($this->end_date) < $now
        ) {
            return false;
        }

        return true;
    }
}
