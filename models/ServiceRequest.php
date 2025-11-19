<?php

namespace app\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\db\Expression;

/**
 * @property int $id
 * @property int $user_id
 * @property int $profile_id
 * @property string $title
 * @property string $description
 * @property string $status
 * @property string|null $reject_reason
 * @property string $created_at
 * @property string $updated_at
 *
 * @property-read User $user
 * @property-read SpecialistProfile $profile
 */
class ServiceRequest extends ActiveRecord
{
    public const STATUS_NEW = 'new';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_DONE = 'done';
    public const STATUS_CANCELLED = 'cancelled';

    public static function tableName(): string
    {
        return '{{%service_requests}}';
    }

    public function init(): void
    {
        parent::init();
        if ($this->isNewRecord && $this->status === null) {
            $this->status = self::STATUS_NEW;
        }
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
            [['user_id', 'profile_id', 'title', 'description'], 'required'],
            [['user_id', 'profile_id'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 150],
            [['reject_reason'], 'string', 'max' => 255],
            [['status'], 'default', 'value' => self::STATUS_NEW],
            [['status'], 'in', 'range' => array_keys(self::statusLabels())],
            [['profile_id'], 'exist', 'targetClass' => SpecialistProfile::class, 'targetAttribute' => 'id'],
            [['user_id'], 'exist', 'targetClass' => User::class, 'targetAttribute' => 'id'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Наименование заявки',
            'description' => 'Содержание заявки',
            'profile_id' => 'Профиль специалиста',
            'status' => 'Статус',
            'reject_reason' => 'Причина отклонения',
            'created_at' => 'Дата создания',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            self::STATUS_NEW => 'Новая',
            self::STATUS_CONFIRMED => 'В работе',
            self::STATUS_DONE => 'Выполнено',
            self::STATUS_CANCELLED => 'Отменено',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function getStatusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'badge bg-info text-dark',
            self::STATUS_DONE => 'badge bg-success',
            self::STATUS_CANCELLED => 'badge bg-danger',
            default => 'badge bg-secondary',
        };
    }

    public function canUserEdit(int $userId): bool
    {
        return $this->user_id === $userId && $this->status === self::STATUS_NEW;
    }

    public function canUserCancel(int $userId): bool
    {
        return $this->user_id === $userId && in_array($this->status, [self::STATUS_NEW, self::STATUS_CONFIRMED], true);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($this->status !== self::STATUS_CANCELLED) {
                $this->reject_reason = null;
            }
            return true;
        }
        return false;
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getProfile()
    {
        return $this->hasOne(SpecialistProfile::class, ['id' => 'profile_id']);
    }
}
