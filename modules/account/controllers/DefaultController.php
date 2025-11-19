<?php

namespace app\modules\account\controllers;

use app\models\ServiceRequest;
use app\models\SpecialistProfile;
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
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'cancel' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $user = Yii::$app->user;
        $requestModel = new ServiceRequest();
        $requestModel->user_id = $user->id;

        if ($requestModel->load(Yii::$app->request->post())) {
            $requestModel->user_id = $user->id;
            $requestModel->status = ServiceRequest::STATUS_NEW;
            if ($requestModel->save()) {
                Yii::$app->session->setFlash('success', 'Заявка успешно создана.');
                return $this->refresh();
            }
        }

        $dataProvider = new ActiveDataProvider([
            'query' => ServiceRequest::find()
                ->with(['profile'])
                ->where(['user_id' => $user->id])
                ->orderBy(['created_at' => SORT_DESC]),
            'pagination' => [
                'pageSize' => 10,
            ],
        ]);

        return $this->render('index', [
            'model' => $requestModel,
            'profiles' => SpecialistProfile::asDropDown(),
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if (!$model->canUserEdit(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('warning', 'Заявку можно редактировать только до подтверждения администратором.');
            return $this->redirect(['index']);
        }

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка обновлена.');
            return $this->redirect(['index']);
        }

        return $this->render('update', [
            'model' => $model,
            'profiles' => SpecialistProfile::asDropDown(),
        ]);
    }

    public function actionView(int $id)
    {
        $model = $this->findModel($id);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCancel(int $id)
    {
        $model = $this->findModel($id);
        if (!$model->canUserCancel(Yii::$app->user->id)) {
            Yii::$app->session->setFlash('danger', 'Нельзя отменить эту заявку.');
            return $this->redirect(['index']);
        }

        $model->status = ServiceRequest::STATUS_CANCELLED;
        if ($model->save(false, ['status', 'updated_at'])) {
            Yii::$app->session->setFlash('success', 'Заявка отменена.');
        } else {
            Yii::$app->session->setFlash('danger', 'Не удалось отменить заявку.');
        }

        return $this->redirect(['index']);
    }

    protected function findModel(int $id): ServiceRequest
    {
        $model = ServiceRequest::find()
            ->where(['id' => $id, 'user_id' => Yii::$app->user->id])
            ->one();

        if ($model === null) {
            throw new NotFoundHttpException('Заявка не найдена.');
        }

        return $model;
    }
}

