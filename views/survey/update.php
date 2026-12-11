<?php

$this->title = 'Редактирование опроса';

?>

<div class="page-header">
    <div>
        <h1 class="page-title">Редактирование опроса</h1>
        <p class="page-description">
            Измените название, описание или период проведения.
        </p>
    </div>
</div>

<?= $this->render('_form', [
    'model' => $model,
]) ?>
