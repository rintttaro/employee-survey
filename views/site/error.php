<?php

use yii\helpers\Html;

$this->title = $name;

?>

<div class="form-card">
    <h1 class="form-title"><?= Html::encode($name) ?></h1>

    <p class="page-description">
        <?= Html::encode($message) ?>
    </p>

    <?php if ((int) $statusCode === 403): ?>
        <p>
            Эта страница доступна только администратору.
        </p>
    <?php endif; ?>

    <div class="form-actions">
        <?= Html::a('Вернуться к опросам', ['/survey/index'], [
            'class' => 'btn btn-primary',
        ]) ?>
    </div>
</div>
