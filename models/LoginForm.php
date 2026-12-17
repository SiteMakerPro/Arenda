<?php

namespace app\models;

use Yii;
use yii\base\Model;

class LoginForm extends Model
{
	public $email;
	public $password;
	public $rememberMe = true;

	private $_user = false;

	public function rules()
	{
		return [
			// email и password обязательны
			[['email', 'password'], 'required'],
			// email должен быть корректным email
			['email', 'email'],
			// rememberMe — булево
			['rememberMe', 'boolean'],
			// пароль проверяется через validatePassword()
			['password', 'validatePassword'],
		];
	}

	public function attributeLabels()
	{
		return [
			'email' => 'Email',
			'password' => 'Пароль',
			'rememberMe' => 'Запомнить меня',
		];
	}

	public function validatePassword($attribute, $params)
	{
		if (!$this->hasErrors()) {
			$user = $this->getUser();

			if (!$user || !$user->validatePassword($this->password)) {
				$this->addError($attribute, 'Неверный email или пароль.');
			}
		}
	}

	public function login()
	{
		if ($this->validate()) {
			return Yii::$app->user->login(
				$this->getUser(),
				$this->rememberMe ? 3600 * 24 * 30 : 0
			);
		}
		return false;
	}

	/**
	 * @return User|null
	 */
	public function getUser()
	{
		if ($this->_user === false) {
			$this->_user = User::findByEmail($this->email);
		}

		return $this->_user;
	}
}
