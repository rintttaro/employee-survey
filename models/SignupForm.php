<?php

namespace app\models;

use Yii;
use yii\base\Model;
use app\models\User;

class SignupForm extends Model
{
    public $name;
    public $email;
    public $password;
    public $role = 'employee';
    public $adminCode;

    public function rules()
    {
        return [
            [['name', 'email', 'password', 'role'], 'required'],
            [['role'], 'in', 'range' => ['employee', 'admin']],
            [['adminCode'], 'validateAdminCode', 'skipOnEmpty' => false],

            [['name'], 'string', 'max' => 100],

            [['email'], 'email'],
            [['email'], 'string', 'max' => 255],
            [
                ['email'],
                'unique',
                'targetClass' => User::class,
                'targetAttribute' => 'email',
                'message' => 'Пользователь с таким email уже зарегистрирован.',
            ],

            [['password'], 'validatePasswordRequirements'],

        ];
    }

    public function validatePasswordRequirements($attribute)
    {
        $password = (string) $this->$attribute;
        if ($password === '') {
            return;
        }
        $length = mb_strlen($password, 'UTF-8');
        $missing = [];
        if ($length < 8) {
            $missing[] = 'минимум 8 символов (сейчас ' . $length . ')';
        }
        if ($length > 72) {
            $missing[] = 'не более 72 символов (сейчас ' . $length . ')';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $missing[] = 'строчная латинская буква';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $missing[] = 'заглавная латинская буква';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $missing[] = 'цифра';
        }
        if (!preg_match('/[\x21-\x2F\x3A-\x40\x5B-\x60\x7B-\x7E]/', $password)) {
            $missing[] = 'специальный символ';
        }
        if (!empty($missing)) {
            $this->addError(
                $attribute,
                'В пароле не хватает: ' . implode(', ', $missing) . '.'
            );
        }
        if (!preg_match('/\A[\x21-\x7E]*\z/', $password)) {
            $this->addError(
                $attribute,
                'Используйте только латинские буквы, цифры и специальные символы. Пробелы и кириллица не допускаются.'
            );
        }
    }

    public function attributeLabels()
    {
        return [
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'password' => 'Пароль',
            'role' => 'Роль',
            'adminCode' => 'Код приглашения администратора',
        ];
    }

    public function validateAdminCode($attribute)
    {
        if ($this->role !== 'admin') {
            return;
        }

        $expectedCode = Yii::$app->params['adminInvitationCode'] ?? '';

        if ($expectedCode === '') {
            $this->addError(
                $attribute,
                'Регистрация администраторов временно недоступна. Обратитесь к действующему администратору.'
            );
            return;
        }

        if (!is_string($this->$attribute) || !hash_equals($expectedCode, $this->$attribute)) {
            $this->addError($attribute, 'Неверный код приглашения администратора.');
        }
    }

    public function signup()
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();

        $user->name = $this->name;
        $user->email = $this->email;

        $user->password_hash = Yii::$app->security
            ->generatePasswordHash($this->password);

        $user->role = $this->role;

        if (!$user->save(false)) {
            $this->addError(
                'email',
                'Не удалось сохранить пользователя. Проверьте данные и структуру базы данных.'
            );

            return null;
        }

        return $user;
    }
}
