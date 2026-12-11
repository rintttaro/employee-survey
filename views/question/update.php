<?php

$this->title = 'Редактирование вопроса';

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Редактирование вопроса</h1>
        <p class="page-description">
            Опрос: <?= \yii\helpers\Html::encode($survey->title) ?>
        </p>
    </div>
</div>

<?= $this->render('_form', [
    'model' => $model,
    'survey' => $survey,
]) ?>
