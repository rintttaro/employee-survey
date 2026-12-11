<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;


$minDate = $model->isNewRecord
    ? date('Y-m-d\TH:i')
    : null;

$startDate = $model->start_date
    ? date('Y-m-d\TH:i', strtotime($model->start_date))
    : '';

$endDate = $model->end_date
    ? date('Y-m-d\TH:i', strtotime($model->end_date))
    : '';

$form = ActiveForm::begin([
    'options' => ['class' => 'form-card form-card-wide'],
]);

?>

<?= $form->field($model, 'title')->textInput([
    'class' => 'form-control',
    'maxlength' => true,
    'placeholder' => 'Например, Оценка качества обучения',
]) ?>

<?= $form->field($model, 'description')->textarea([
    'class' => 'form-control form-textarea',
    'placeholder' => 'Кратко опишите цель опроса',
]) ?>

<?= $form->field($model, 'start_date')->input('datetime-local', [
    'class' => 'form-control',
    'value' => $startDate,
    'min' => $minDate,
]) ?>

<?= $form->field($model, 'end_date')->input('datetime-local', [
    'class' => 'form-control',
    'value' => $endDate,
    'min' => $minDate,
]) ?>

<div class="form-hint">
    Опрос будет доступен сотрудникам в пределах указанных дат.
    Пустую дату можно оставить без ограничения с этой стороны.
</div>

<div class="form-actions">

    <?= Html::submitButton('Сохранить', [
        'class' => 'btn btn-primary',
    ]) ?>

    <?= Html::a('Отмена', ['/survey/index'], [
        'class' => 'btn btn-light',
    ]) ?>

</div>

<?php ActiveForm::end(); ?>
