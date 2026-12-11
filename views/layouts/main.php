<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->beginPage();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?> | Employee Survey</title>
    <?= Html::csrfMetaTags() ?>
    <?php
    $cssPath = Yii::getAlias('@webroot/css/site.css');
    $cssVersion = is_file($cssPath) ? filemtime($cssPath) : 1;

    $this->registerCssFile(
        Yii::getAlias('@web') . '/css/site.css?v=' . $cssVersion
    );
    ?>

    <?php $this->head() ?>

    <style>
        body,
        .topbar,
        .topbar * {
            font-family: Arial, Helvetica, sans-serif !important;
        }
    </style>
</head>
<body>
<?php $this->beginBody(); ?>

<header class="topbar">
    <div class="topbar-inner">
        <a href="<?= Url::to(['/survey/index']) ?>" class="brand">
            Employee Survey
        </a>

        <nav class="navigation">
            <?php if (Yii::$app->user->isGuest): ?>

                <?= Html::a('Вход', ['/site/login'], [
                    'class' => 'nav-link',
                ]) ?>

                <?= Html::a('Регистрация', ['/site/signup'], [
                    'class' => 'nav-link',
                ]) ?>

            <?php else: ?>

                <?= Html::a('Опросы', ['/survey/index'], [
                    'class' => 'nav-link',
                ]) ?>

                <?php if (Yii::$app->user->identity->isAdmin()): ?>

                    <?= Html::a('Результаты', ['/answer/results'], [
                        'class' => 'nav-link',
                    ]) ?>

                <?php else: ?>

                    <?= Html::a('Мои ответы', ['/answer/my-answers'], [
                        'class' => 'nav-link',
                    ]) ?>

                <?php endif; ?>

                <?= Html::beginForm(['/site/logout'], 'post', [
                    'class' => 'logout-form',
                ]) ?>

                    <?= Html::submitButton('Выйти', [
                        'class' => 'nav-button',
                    ]) ?>

                <?= Html::endForm() ?>

            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main-content">

    <?php foreach (Yii::$app->session->getAllFlashes(true) as $type => $message): ?>

        <div class="flash-message flash-<?= Html::encode($type) ?>">
            <?= Html::encode($message) ?>
        </div>

    <?php endforeach; ?>

    <?= $content ?>

</main>

<footer class="footer">
    Employee Survey
</footer>

<?php $this->endBody(); ?>
</body>
</html>
<?php $this->endPage(); ?>
