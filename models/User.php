<?php

namespace app\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;
use yii\web\IdentityInterface;

/**
 * @property int $id
 * @property string $full_name
 * @property string $username
 * @property string $email
 * @property string $phone
 * @property string $password_hash
 * @property string $address
 * @property string $role
 * @property string $auth_key
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read ServiceRequest[] $requests
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const ROLE_USER = 'user';
    public const ROLE_ADMIN = 'admin';

    public static function tableName(): string
    {
        return '{{%users}}';
    }

    public function behaviors(): array
    {
        return [
            [
                'class' => TimestampBehavior::class,
                'value' => new Expression('CURRENT_TIMESTAMP'),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }

    public function rules(): array
    {
        return [
            [['full_name', 'username', 'email', 'phone', 'address', 'password_hash', 'auth_key', 'role'], 'required'],
            [['full_name', 'email', 'address'], 'string', 'max' => 255],
            [['username'], 'string', 'max' => 64],
            [['phone'], 'string', 'max' => 20],
            [['role'], 'in', 'range' => [self::ROLE_USER, self::ROLE_ADMIN]],
            [['username'], 'unique'],
            [['email'], 'unique'],
            [['email'], 'email'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'full_name' => 'ФИО',
            'username' => 'Логин',
            'email' => 'Email',
            'phone' => 'Телефон',
            'address' => 'Адрес проживания',
            'role' => 'Роль',
        ];
    }

    public static function findIdentity($id): ?IdentityInterface
    {
        return static::findOne($id);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?IdentityInterface
    {
        return null;
    }

    public static function findByUsername(string $username): ?self
    {
        return static::find()->where(['username' => $username])->one();
    }

    public function getId(): int|string|null
    {
        return $this->getPrimaryKey();
    }

    public function getAuthKey(): string
    {
        return $this->auth_key;
    }

    public function validateAuthKey($authKey): bool
    {
        return $this->auth_key === $authKey;
    }

    public function validatePassword(string $password): bool
    {
        if ($this->isSecureHash($this->password_hash)) {
            return Yii::$app->security->validatePassword($password, $this->password_hash);
        }

        $legacyHash = hash('sha256', $password);
        if (hash_equals($this->password_hash, $legacyHash)) {
            $this->setPassword($password);
            $this->updateAttributes(['password_hash' => $this->password_hash]);
            return true;
        }

        return false;
    }

    private function isSecureHash(string $hash): bool
    {
        return strpos($hash, '$2y$') === 0
            || strpos($hash, '$2a$') === 0
            || strpos($hash, '$2b$') === 0
            || strpos($hash, '$argon2') === 0;
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Yii::$app->security->generatePasswordHash($password);
    }

    public function generateAuthKey(): void
    {
        $this->auth_key = Yii::$app->security->generateRandomString();
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function getRequests()
    {
        return $this->hasMany(ServiceRequest::class, ['user_id' => 'id']);
    }
}
