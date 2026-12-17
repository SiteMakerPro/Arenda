<?php

namespace app\models;

use Yii;
use yii\web\IdentityInterface;

/**
 * This is the model class for table "user".
 *
 * @property int $id
 * @property string $email
 * @property string $password_hash
 * @property string $phone
 * @property int $role_id
 *
 * @property Rental[] $rentals
 * @property Role $role
 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{
	/**
	 * {@inheritdoc}
	 */
	public static function tableName()
	{
		return 'user';
	}

	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['email', 'password_hash'], 'required'],
			['email', 'email'],
			['email', 'unique'],
			['phone', 'string', 'max' => 20],
			['password_hash', 'string', 'min' => 6],
			[['role_id'], 'integer'],
		];
	}

	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			[['email', 'password_hash'], 'required'],
			['email', 'email'],
			['email', 'unique'],
			['phone', 'string', 'max' => 20],
			['password_hash', 'string', 'min' => 6],
			[['role_id'], 'integer'],
		];
	}

	/**
	 * Gets query for [[Rentals]].
	 *
	 * @return \yii\db\ActiveQuery
	 */
	public function getRentals()
	{
		return $this->hasMany(Rental::className(), ['user_id' => 'id']);
	}

	/**
	 * Gets query for [[Role]].
	 *
	 * @return \yii\db\ActiveQuery
	 */
	public function getRole()
	{
		return $this->hasOne(Role::className(), ['id' => 'role_id']);
	}
	public static function findIdentity($id)
	{
		return static::findOne($id);
	}

	public static function findIdentityByAccessToken($token, $type = null)
	{
		return null; // токены не используем
	}

	public function getId()
	{
		return $this->id;
	}

	public function getAuthKey()
	{
		return null; // поле auth_key в таблице отсутствует
	}

	public function validateAuthKey($authKey)
	{
		return false;
	}
	public function validatePassword($password)
	{
		return $password === $this->password_hash;
	}
	public function isAdmin()
	{
		return $this->role_id == 1; // id роли администратора
	}
	public static function findByEmail($email)
	{
		return static::findOne(['email' => $email]);
	}
}
