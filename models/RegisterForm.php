<?php

namespace app\models;

use yii\base\Model;

class RegisterForm extends Model
{
    public string $full_name = '';
    public string $username = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $password = '';
    public string $password_repeat = '';

    public function rules(): array
    {
        return [
            [['full_name', 'username', 'email', 'phone', 'address', 'password', 'password_repeat'], 'required'],
            [['full_name', 'username', 'email', 'phone', 'address'], 'trim'],
            ['full_name', 'match', 'pattern' => '/^[А-ЯЁа-яё\- ]+$/u', 'message' => 'Используйте кириллицу, пробелы и дефис.'],
            ['username', 'match', 'pattern' => '/^[A-Za-z-]+$/', 'message' => 'Разрешены только латинские буквы и дефис.'],
            ['username', 'string', 'min' => 3, 'max' => 64],
            ['username', 'filter', 'filter' => 'mb_strtolower'],
            ['username', 'unique', 'targetClass' => User::class, 'message' => 'Логин уже занят.'],
            ['email', 'filter', 'filter' => 'mb_strtolower'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'message' => 'Email уже используется.'],
            ['phone', 'match', 'pattern' => '/^\+7-\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', 'message' => 'Телефон должен быть в формате +7-(XXX)-XXX-XX-XX.'],
            ['password', 'match', 'pattern' => '/^(?=.*[A-Z])(?=.*\d)[A-Za-z\d]{8,}$/', 'message' => 'Пароль: минимум 8 символов, 1 заглавная латинская буква и 1 цифра.'],
            ['password_repeat', 'compare', 'compareAttribute' => 'password', 'message' => 'Пароли должны совпадать.'],
            ['address', 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'full_name' => 'ФИО',
            'username' => 'Логин',
            'email' => 'Email',
            'phone' => 'Мобильный телефон',
            'address' => 'Адрес проживания',
            'password' => 'Пароль',
            'password_repeat' => 'Повтор пароля',
        ];
    }

    public function register(): ?User
    {
        if (!$this->validate()) {
            return null;
        }

        $user = new User();
        $user->full_name = $this->full_name;
        $user->username = $this->username;
        $user->email = $this->email;
        $user->phone = $this->phone;
        $user->address = $this->address;
        $user->role = User::ROLE_USER;
        $user->setPassword($this->password);
        $user->generateAuthKey();

        if ($user->save()) {
            return $user;
        }

        $this->addErrors($user->getErrors());
        return null;
    }
}

