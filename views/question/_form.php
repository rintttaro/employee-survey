<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$types = [
    'scale' => 'Оценка по шкале (1–5)',
    'single_choice' => 'Выбор одного варианта',
    'text' => 'Текстовый комментарий',
];

$form = ActiveForm::begin([
    'options' => ['class' => 'form-card form-card-wide'],
]);

?>

<?= $form->field($model, 'question_text')->textarea([
    'class' => 'form-control form-textarea',
    'placeholder' => 'Введите текст вопроса',
]) ?>

<?= $form->field($model, 'type')->dropDownList($types, [
    'class' => 'form-control',
    'id' => 'question-type',
    'prompt' => 'Выберите тип ответа',
]) ?>

<div id="options-field">

    <?= $form->field($model, 'options')->textarea([
        'class' => 'form-control form-textarea',
        'rows' => 6,
        'placeholder' => "Отлично\nХорошо\nУдовлетворительно\nПлохо",
    ]) ?>

    <div class="form-hint">
        Каждый вариант вводите с новой строки.
        Необходимо указать минимум два варианта.
    </div>

</div>

<div class="form-hint" id="type-hint">
    Для вопросов с оценкой используется шкала от 1 до 5.
    Для текстового вопроса респондент самостоятельно вводит ответ.
</div>

<div class="form-actions">

    <?= Html::submitButton('Сохранить вопрос', [
        'class' => 'btn btn-primary',
    ]) ?>

    <?= Html::a('Отмена', [
        '/question/index',
        'surveyId' => $survey->id,
    ], [
        'class' => 'btn btn-light',
    ]) ?>

</div>

<?php ActiveForm::end(); ?>

<?php

$this->registerJs(<<<JS
const typeSelect = document.getElementById('question-type');
const optionsField = document.getElementById('options-field');
const typeHint = document.getElementById('type-hint');

function updateQuestionType() {
    const isSingleChoice = typeSelect.value === 'single_choice';

    optionsField.style.display = isSingleChoice ? 'block' : 'none';

    typeHint.style.display = isSingleChoice ? 'none' : 'block';
}

typeSelect.addEventListener('change', updateQuestionType);

updateQuestionType();
JS
);

?>
