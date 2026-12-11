<?php

use yii\helpers\Html;

$this->title = 'Результаты опросов';

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Результаты опросов</h1>
        <p class="page-description">
            Просмотр результатов всех проведённых опросов.
        </p>
    </div>
</div>

<?php if (empty($surveys)): ?>

    <div class="empty-state">
        <h3>Опросов пока нет</h3>
        <p>После создания опросы появятся в этом разделе.</p>
    </div>

<?php else: ?>

    <div class="panel">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Название опроса</th>
                        <th>Начало</th>
                        <th>Окончание</th>
                        <th>Результаты</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($surveys as $survey): ?>

                        <tr>
                            <td>
                                <?= Html::encode($survey->title) ?>
                            </td>

                            <td>
                                <?= $survey->start_date
                                    ? Html::encode(Yii::$app->formatter->asDatetime($survey->start_date))
                                    : '—' ?>
                            </td>

                            <td>
                                <?= $survey->end_date
                                    ? Html::encode(Yii::$app->formatter->asDatetime($survey->end_date))
                                    : '—' ?>
                            </td>

                            <td>
                                <?= Html::a('Посмотреть', [
                                    '/answer/survey-results',
                                    'surveyId' => $survey->id,
                                ], [
                                    'class' => 'btn btn-primary',
                                ]) ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>

<?php endif; ?>
