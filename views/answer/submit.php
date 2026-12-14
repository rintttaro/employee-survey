<?php

use yii\helpers\Html;

$this->title = 'Прохождение опроса';

?>

<div class="page-header">
    <div>
        <h1 class="page-title">
            <?= Html::encode($survey->title) ?>
        </h1>

        <p class="page-description">
            Ответьте на все вопросы и отправьте форму.
        </p>
    </div>

    <?= Html::a('Назад к опросам', ['/survey/index'], [
        'class' => 'btn btn-light',
    ]) ?>
</div>

<?php if (!empty($errors)): ?>

    <div class="error-summary">
        <strong>Не удалось отправить ответы:</strong>

        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= Html::encode($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>

<?php endif; ?>

<div class="panel">
    <p class="detail-description">
        <?= nl2br(Html::encode($survey->description)) ?>
    </p>
</div>

<?= Html::beginForm([
    '/answer/submit',
    'surveyId' => $survey->id,
], 'post', [
    'id' => 'answer-submit-form',
]) ?>

    <?php foreach ($questions as $index => $question): ?>

        <?php
        $value = $postedAnswers[$question->id] ?? '';

        if (!is_scalar($value)) {
            $value = '';
        }
        ?>

        <div class="question-form-card">

            <h3>
                <span class="question-number">
                    <?= $index + 1 ?>.
                </span>

                <?= Html::encode($question->question_text) ?>
            </h3>

            <?php if ($question->type === 'scale'): ?>

                <p class="form-hint">
                    Выберите оценку от 1 до 5.
                </p>

                <?= Html::radioList(
                    'answers[' . $question->id . ']',
                    $value,
                    [
                        1 => '1',
                        2 => '2',
                        3 => '3',
                        4 => '4',
                        5 => '5',
                    ],
                    [
                        'class' => 'radio-list',
                        'itemOptions' => [
                            'required' => true,
                        ],
                    ]
                ) ?>

            <?php elseif ($question->type === 'single_choice'): ?>

                <?php $options = $question->getOptionsList(); ?>

                <?php if (!empty($options)): ?>

                    <?= Html::radioList(
                        'answers[' . $question->id . ']',
                        $value,
                        array_combine($options, $options),
                        [
                            'class' => 'radio-list',
                            'itemOptions' => [
                                'required' => true,
                            ],
                        ]
                    ) ?>

                <?php else: ?>

                    <p class="help-block-error">
                        Для этого вопроса пока не добавлены варианты ответа.
                    </p>

                <?php endif; ?>

            <?php elseif ($question->type === 'text'): ?>

                <?= Html::textarea(
                    'answers[' . $question->id . ']',
                    $value,
                    [
                        'class' => 'form-control form-textarea',
                        'placeholder' => 'Введите ваш ответ',
                        'required' => true,
                    ]
                ) ?>

            <?php else: ?>

                <p class="muted">
                    Для этого вопроса не настроен тип ответа.
                </p>

            <?php endif; ?>

        </div>

    <?php endforeach; ?>

    <div class="form-actions">
        <?= Html::submitButton('Отправить ответы', [
            'class' => 'btn btn-primary',
        ]) ?>
    </div>

<?= Html::endForm() ?>

<?php

$this->registerJs(<<<JS
document.getElementById('answer-submit-form').addEventListener('submit', function (event) {
    if (!this.checkValidity()) {
        event.preventDefault();
        this.reportValidity();
        return;
    }

    if (!confirm('Отправить ответы? После отправки изменить их будет нельзя.')) {
        event.preventDefault();
    }
});
JS
);

?>
