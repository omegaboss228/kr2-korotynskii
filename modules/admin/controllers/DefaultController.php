<?php

namespace app\modules\admin\controllers;

use app\models\ServiceRequest;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class DefaultController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                        'matchCallback' => static function () {
                            return !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();
                        },
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'update-status' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => ServiceRequest::find()
                ->with(['user', 'profile'])
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 15,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdateStatus(int $id)
    {
        $model = $this->findModel($id);
        $status = Yii::$app->request->post('status');
        $reason = Yii::$app->request->post('reject_reason');

        if (!array_key_exists($status, ServiceRequest::statusLabels())) {
            Yii::$app->session->setFlash('danger', 'Недопустимый статус.');
            return $this->redirect(['index']);
        }

        if ($status === ServiceRequest::STATUS_CANCELLED && empty($reason)) {
            Yii::$app->session->setFlash('warning', 'Для отклонения заявки необходимо указать причину.');
            return $this->redirect(['index']);
        }

        $model->status = $status;
        $model->reject_reason = $status === ServiceRequest::STATUS_CANCELLED ? $reason : null;

        if ($model->save(false, ['status', 'reject_reason', 'updated_at'])) {
            Yii::$app->session->setFlash('success', 'Статус заявки обновлён.');
        } else {
            Yii::$app->session->setFlash('danger', 'Не удалось обновить статус.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): ServiceRequest
    {
        $model = ServiceRequest::find()->with(['user', 'profile'])->where(['id' => $id])->one();
        if ($model === null) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }

        return $model;
    }
}

