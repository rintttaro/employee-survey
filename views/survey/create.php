<?php

$this->title = 'Создание опроса';

?>

<div class="survey-form-page">

    <h1 class="survey-form-title">Создание опроса</h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>