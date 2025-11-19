<?php

namespace app\modules\account;

use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

/**
 * Account module for end users.
 */
class Module extends \yii\base\Module
{
    public $controllerNamespace = 'app\modules\account\controllers';

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'denyCallback' => static function () {
                    throw new ForbiddenHttpException('Авторизуйтесь, чтобы управлять заявками.');
                },
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }
        $access = $this->getBehavior('access');
        return $access ? $access->beforeAction($action) : true;
    }
}
