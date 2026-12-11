<?php

use yii\helpers\Html;

$this->title = $survey
    ? 'Мои ответы — ' . $survey->title
    : 'Мои ответы';

?>

<div class="page-header">
    <div>
    <h1 class="page-title">
    <?= $survey
        ? 'Мои ответы на опрос'
        : 'Мои ответы' ?>
    </h1>

    <p class="page-description">
        <?= $survey
            ? Html::encode($survey->title)
            : 'История ваших ответов на опросы.' ?>
    </p>
    </div>

    <?= Html::a('К опросам', ['/survey/index'], [
        'class' => 'btn btn-primary',
    ]) ?>
</div>

<?php if (empty($answers)): ?>

    <div class="empty-state">
        <h3>Ответов пока нет</h3>
        <p>После прохождения опроса ваши ответы появятся здесь.</p>
    </div>

<?php else: ?>

    <?php foreach ($answers as $answer): ?>
        <div class="answer-card panel">
            <?php if ($answer->question && $answer->question->survey): ?>
                <h2 class="section-title">
                    <?= Html::encode($answer->question->survey->title) ?>
                </h2>
                <h3>
                    <?= Html::encode($answer->question->question_text) ?>
                </h3>
            <?php else: ?>
                <h3>Вопрос недоступен</h3>
            <?php endif; ?>

            <div class="form-hint">
                Дата ответа:
                <?= Html::encode(
                    Yii::$app->formatter->asDatetime($answer->created_at)
                ) ?>
            </div>

            <div class="answer-value">
                <span><?= Html::encode($answer->answer_value) ?></span>
            </div>

        </div>

    <?php endforeach; ?>

<?php endif; ?>
