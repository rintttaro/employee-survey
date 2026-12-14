<?php

use yii\helpers\Html;

$this->title = $survey->title;

$isAdmin = Yii::$app->user->identity->isAdmin();

?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <?= Html::encode($survey->title) ?>
        </h1>

        <p class="page-description">
            Информация об опросе и его вопросы.
        </p>
    </div>

    <?= Html::a('Назад к опросам', ['index'], [
        'class' => 'btn btn-light',
    ]) ?>
</div>

<div class="panel survey-detail">
    <h2 class="section-title">Описание</h2>

    <div class="detail-description">
        <?= nl2br(Html::encode(
            $survey->description ?: 'Описание не указано.'
        )) ?>
    </div>

    <div class="detail-meta">
        <span>
            Начало:
            <?= $survey->start_date
                ? Html::encode(Yii::$app->formatter->asDatetime($survey->start_date))
                : 'не указано' ?>
        </span>

        <span>
            Окончание:
            <?= $survey->end_date
                ? Html::encode(Yii::$app->formatter->asDatetime($survey->end_date))
                : 'не указано' ?>
        </span>
    </div>

    <?php if ($isAdmin): ?>

        <div class="detail-actions">
            <?= Html::a('Редактировать опрос', [
                'update',
                'id' => $survey->id,
            ], [
                'class' => 'btn btn-secondary',
            ]) ?>

            <?= Html::a('Управление вопросами', [
                '/question/index',
                'surveyId' => $survey->id,
            ], [
                'class' => 'btn btn-primary',
            ]) ?>

            <?= Html::beginForm([
                'delete',
                'id' => $survey->id,
            ], 'post', [
                'class' => 'inline-form',
                'onsubmit' => "return confirm('Удалить этот опрос?');",
            ]) ?>

                <?= Html::submitButton('Удалить опрос', [
                    'class' => 'btn btn-danger',
                ]) ?>

            <?= Html::endForm() ?>
        </div>

    <?php elseif (!empty($isCompleted)): ?>

        <div class="detail-actions">
            <?= Html::a('Посмотреть ответы', [
                '/answer/my-answers',
                'surveyId' => $survey->id,
            ], [
                'class' => 'btn btn-secondary',
            ]) ?>
        </div>

    <?php elseif ($survey->isAvailable() && !empty($questions)): ?>

        <div class="detail-actions">
            <?= Html::a('Пройти опрос', [
                '/answer/submit',
                'surveyId' => $survey->id,
            ], [
                'class' => 'btn btn-primary',
            ]) ?>
        </div>

    <?php endif; ?>
</div>

<div class="panel">
    <h2 class="section-title">
        Вопросы (<?= count($questions) ?>)
    </h2>

    <?php if (empty($questions)): ?>

        <div class="empty-state">
            <h3>Вопросов пока нет</h3>
            <p>В этом опросе ещё не добавлены вопросы.</p>
        </div>

    <?php else: ?>

        <div class="question-list">

            <?php foreach ($questions as $index => $question): ?>

                <article class="question-card">
                    <h3>
                        <span class="question-number">
                            <?= $index + 1 ?>.
                        </span>

                        <?= Html::encode($question->question_text) ?>
                    </h3>

                    <div class="question-type">
                        <?php
                        $types = [
                            'scale' => 'Оценка по шкале 1–5',
                            'single_choice' => 'Выбор одного варианта',
                            'text' => 'Текстовый комментарий',
                        ];
                        ?>

                        <?= Html::encode(
                            $types[$question->type] ?? $question->type
                        ) ?>
                    </div>
                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>
</div>
