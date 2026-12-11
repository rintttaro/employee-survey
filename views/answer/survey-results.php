<?php

use yii\helpers\Html;

$this->title = 'Результаты: ' . $survey->title;

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Результаты опроса</h1>
        <p class="page-description">
            <?= Html::encode($survey->title) ?>
        </p>
    </div>

    <?= Html::a('К списку результатов', ['/answer/results'], [
        'class' => 'btn btn-light',
    ]) ?>
</div>

<?php if (empty($questions)): ?>

    <div class="empty-state">
        <h3>В опросе нет вопросов</h3>
    </div>

<?php else: ?>

    <?php foreach ($questions as $index => $question): ?>

        <div class="panel">

            <h2 class="section-title">
                <?= $index + 1 ?>.
                <?= Html::encode($question->question_text) ?>
            </h2>

            <?php if (empty($question->answers)): ?>

                <div class="empty-state">
                    На этот вопрос пока никто не ответил.
                </div>

            <?php else: ?>

                <p class="muted">
                    Количество ответов: <?= count($question->answers) ?>
                </p>

                <div class="table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Сотрудник</th>
                                <th>Email</th>
                                <th>Ответ</th>
                                <th>Дата</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($question->answers as $answer): ?>

                                <tr>
                                    <td>
                                        <?= $answer->user
                                            ? Html::encode($answer->user->name)
                                            : 'Пользователь не найден' ?>
                                    </td>

                                    <td>
                                        <?= $answer->user
                                            ? Html::encode($answer->user->email)
                                            : '—' ?>
                                    </td>

                                    <td>
                                        <?= nl2br(Html::encode($answer->answer_value)) ?>
                                    </td>

                                    <td>
                                        <?= Html::encode(
                                            Yii::$app->formatter->asDatetime($answer->created_at)
                                        ) ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
