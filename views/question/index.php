<?php

use yii\helpers\Html;

$this->title = 'Вопросы опроса';

$types = [
    'scale' => 'Оценка по шкале 1–5',
    'single_choice' => 'Выбор одного варианта',
    'text' => 'Текстовый комментарий',
];

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Вопросы опроса</h1>
        <p class="page-description">
            <?= Html::encode($survey->title) ?>
        </p>
    </div>

    <?= Html::a('Добавить вопрос', [
        'create',
        'surveyId' => $survey->id,
    ], [
        'class' => 'btn btn-primary',
    ]) ?>
</div>

<div class="panel">

    <?php if (empty($questions)): ?>

        <div class="empty-state">
            <h3>Вопросов пока нет</h3>
            <p>Добавьте первый вопрос для этого опроса.</p>
        </div>

    <?php else: ?>

        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Текст вопроса</th>
                        <th>Тип ответа</th>
                        <th>Действия</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($questions as $index => $question): ?>

                        <tr>
                            <td><?= $index + 1 ?></td>

                            <td>
                                <?= Html::encode($question->question_text) ?>
                            </td>

                            <td>
                                <?= Html::encode(
                                    $types[$question->type] ?? $question->type
                                ) ?>
                            </td>

                            <td>
                                <div class="card-actions">

                                    <?= Html::a('Изменить', [
                                        'update',
                                        'id' => $question->id,
                                    ], [
                                        'class' => 'btn btn-secondary',
                                    ]) ?>

                                    <?= Html::beginForm([
                                        'delete',
                                        'id' => $question->id,
                                    ], 'post', [
                                        'class' => 'inline-form',
                                        'onsubmit' => "return confirm('Удалить вопрос?');",
                                    ]) ?>

                                        <?= Html::submitButton('Удалить', [
                                            'class' => 'btn btn-danger',
                                        ]) ?>

                                    <?= Html::endForm() ?>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    <?php endif; ?>

    <div class="form-actions">
        <?= Html::a('Вернуться к опросу', [
            '/survey/view',
            'id' => $survey->id,
        ], [
            'class' => 'btn btn-light',
        ]) ?>
    </div>

</div>
