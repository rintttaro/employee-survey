<?php

use yii\helpers\Html;

$this->title = 'Опросы';

$isAdmin = Yii::$app->user->identity->isAdmin();
$completedSurveyIds = $completedSurveyIds ?? [];

$formatDateRange = function ($startDate, $endDate) {

    $months = [
        1 => 'января',
        2 => 'февраля',
        3 => 'марта',
        4 => 'апреля',
        5 => 'мая',
        6 => 'июня',
        7 => 'июля',
        8 => 'августа',
        9 => 'сентября',
        10 => 'октября',
        11 => 'ноября',
        12 => 'декабря',
    ];

    if (!$startDate && !$endDate) {
        return 'Сроки не указаны';
    }

    if (!$startDate) {
        $date = new DateTime($endDate);

        return 'До ' . $date->format('j') . ' '
            . $months[(int) $date->format('n')];
    }

    if (!$endDate) {
        $date = new DateTime($startDate);

        return 'С ' . $date->format('j') . ' '
            . $months[(int) $date->format('n')];
    }

    $start = new DateTime($startDate);
    $end = new DateTime($endDate);

    $startDay = $start->format('j');
    $endDay = $end->format('j');

    $startMonth = (int) $start->format('n');
    $endMonth = (int) $end->format('n');

    $startYear = $start->format('Y');
    $endYear = $end->format('Y');

    if ($startMonth === $endMonth && $startYear === $endYear) {
        return $startDay . '–' . $endDay . ' ' . $months[$endMonth];
    }

    if ($startYear === $endYear) {
        return $startDay . ' ' . $months[$startMonth]
            . ' – ' . $endDay . ' ' . $months[$endMonth];
    }

    return $startDay . ' ' . $months[$startMonth] . ' '
        . $startYear . ' – ' . $endDay . ' '
        . $months[$endMonth] . ' ' . $endYear;
};

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Опросы</h1>

        <p class="page-description">
            <?= $isAdmin
                ? 'Управление опросами системы.'
                : 'Доступные опросы, в которых вы можете принять участие.' ?>
        </p>
    </div>

    <?php if ($isAdmin): ?>
        <?= Html::a('Создать опрос', ['create'], [
            'class' => 'btn btn-primary',
        ]) ?>
    <?php endif; ?>
</div>

<?php if (empty($surveys)): ?>

    <div class="empty-state">
        <h3>Опросов пока нет</h3>

        <p>
            <?= $isAdmin
                ? 'Создайте первый опрос, чтобы он появился в этом списке.'
                : 'Сейчас нет доступных для прохождения опросов.' ?>
        </p>
    </div>

<?php else: ?>

    <div class="survey-grid">

        <?php foreach ($surveys as $survey): ?>
            <article class="survey-card">
                <h3>
                    <?= Html::encode($survey->title) ?>
                </h3>

                <p>
                    <?= Html::encode(
                        $survey->description ?: 'Описание не указано.'
                    ) ?>
                </p>

                <div class="survey-meta">
                    Сроки:
                    <?= Html::encode(
                        $formatDateRange(
                            $survey->start_date,
                            $survey->end_date
                        )
                    ) ?>
                </div>

                <div class="card-actions">

                    <?php if (
                        !$isAdmin &&
                        in_array($survey->id, $completedSurveyIds)
                    ): ?>

                        <?= Html::a('Посмотреть ответы', [
                            '/answer/my-answers',
                            'surveyId' => $survey->id,
                        ], [
                            'class' => 'btn btn-secondary',
                        ]) ?>

                    <?php else: ?>
                        <?= Html::a('Подробнее', [
                            'view',
                            'id' => $survey->id,
                        ], [
                            'class' => 'btn btn-primary',
                        ]) ?>
                    <?php endif; ?>

                    <?php if ($isAdmin): ?>
                        <?= Html::a('Редактировать', [
                            'update',
                            'id' => $survey->id,
                        ], [
                            'class' => 'btn btn-secondary',
                        ]) ?>
                    <?php endif; ?>

                </div>

            </article>

        <?php endforeach; ?>

    </div>

<?php endif; ?>
