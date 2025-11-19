<?php

namespace app\models;

use yii\db\ActiveRecord;

/**
 * @property int $id
 * @property string $title
 * @property string|null $description
 */
class SpecialistProfile extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%specialist_profiles}}';
    }

    public function rules(): array
    {
        return [
            [['title'], 'required'],
            [['title'], 'string', 'max' => 64],
            [['description'], 'string', 'max' => 255],
            [['title'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => 'Профиль специалиста',
            'description' => 'Описание',
        ];
    }

    public static function asDropDown(): array
    {
        return static::find()
            ->select(['title', 'id'])
            ->orderBy(['title' => SORT_ASC])
            ->indexBy('id')
            ->column();
    }
}
