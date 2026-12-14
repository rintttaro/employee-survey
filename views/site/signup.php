<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Регистрация';

?>

<div class="form-card">

    <h1 class="form-title">Регистрация</h1>

    <p class="signup-role-note">
        Создайте учётную запись и выберите роль. Для регистрации администратора потребуется код приглашения, выданный действующим администратором.
    </p>

    <?php $form = ActiveForm::begin([
        'id' => 'signup-form',
    ]); ?>

        <?= $form->field($model, 'name')->textInput([
            'class' => 'form-control',
            'placeholder' => 'Ваше имя',
            'autofocus' => true,
        ]) ?>

        <?= $form->field($model, 'email')->textInput([
            'class' => 'form-control',
            'type' => 'email',
            'placeholder' => 'example@mail.ru',
        ]) ?>

        <div class="form-group">

            <?= Html::activeLabel($model, 'password') ?>

            <div class="password-wrapper">

                <?= Html::activePasswordInput($model, 'password', [
                    'class' => 'form-control',
                    'id' => 'signup-password',
                    'placeholder' => 'Придумайте пароль',
                    'autocomplete' => 'new-password',
                ]) ?>

                <button
                    type="button"
                    class="password-toggle"
                    data-target="signup-password"
                    aria-label="Показать пароль"
                >
                    <svg class="eye-open" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>

                    <svg class="eye-closed" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.7 15.7 0 0 1-3.1 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1 0 2-.2 2.9-.5"/>
                    </svg>
                </button>

            </div>

            <?= Html::error($model, 'password', [
                'class' => 'help-block-error',
            ]) ?>

            <div class="form-hint">
                Пароль должен содержать от 8 до 72 символов:
                заглавную и строчную латинские буквы, цифру и специальный символ.
                Без пробелов и кириллицы.
            </div>

        </div>

        <?= $form->field($model, 'role')->dropDownList([
            'employee' => 'Сотрудник',
            'admin' => 'Администратор',
        ], [
            'class' => 'form-control',
            'id' => 'signup-role',
        ]) ?>

        <div class="form-group" id="admin-code-group" style="display: none;">
            <?= $form->field($model, 'adminCode')->passwordInput([
                'class' => 'form-control',
                'placeholder' => 'Введите код приглашения',
                'autocomplete' => 'off',
            ])->hint('Код можно получить у действующего администратора.') ?>
        </div>

        <div class="form-actions">
            <?= Html::submitButton('Зарегистрироваться', [
                'class' => 'btn btn-primary',
            ]) ?>
        </div>

    <?php ActiveForm::end(); ?>

    <div class="auth-note">
        Уже есть аккаунт?
        <?= Html::a('Войти', ['site/login']) ?>
    </div>

</div>

<?php

$this->registerJs(<<<JS
var roleSelect = document.getElementById('signup-role');
var adminCodeGroup = document.getElementById('admin-code-group');

function updateAdminCodeVisibility() {
    if (roleSelect && adminCodeGroup) {
        adminCodeGroup.style.display = roleSelect.value === 'admin' ? 'block' : 'none';
    }
}

if (roleSelect) {
    roleSelect.addEventListener('change', updateAdminCodeVisibility);
    updateAdminCodeVisibility();
}

document.querySelectorAll('.password-toggle').forEach(function (button) {
    const passwordInput = document.getElementById(button.dataset.target);

    if (!passwordInput) {
        return;
    }

    button.addEventListener('click', function () {
        const showPassword = passwordInput.type === 'password';

        passwordInput.type = showPassword ? 'text' : 'password';

        button.classList.toggle('is-visible', showPassword);
        button.setAttribute(
            'aria-label',
            showPassword ? 'Скрыть пароль' : 'Показать пароль'
        );
    });
});
JS
);

?>
