<?php

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ServiceRequest $model */
/** @var array $profiles */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Мои заявки';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="account-default-index">
    <h1><?= Html::encode($this->title) ?></h1>
    <p>Здесь вы можете создать новую заявку и посмотреть историю обращений.</p>

    <div class="row">
        <div class="col-lg-5">
            <h3>Новая заявка</h3>
            <p>Все поля обязательны к заполнению.</p>

            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'title')->textInput(['maxlength' => true]) ?>
            <?= $form->field($model, 'profile_id')->dropDownList($profiles, ['prompt' => 'Выберите профиль']) ?>
            <?= $form->field($model, 'description')->textarea(['rows' => 4]) ?>

            <div class="form-group">
                <?= Html::submitButton('Создать заявку', ['class' => 'btn btn-primary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
        <div class="col-lg-7">
            <h3>История заявок</h3>
            <?= GridView::widget([
                'dataProvider' => $dataProvider,
                'summary' => '',
                'columns' => [
                    [
                        'attribute' => 'title',
                        'label' => 'Наименование',
                    ],
                    [
                        'attribute' => 'profile_id',
                        'label' => 'Профиль',
                        'value' => static function ($request) {
                            return $request->profile->title ?? '';
                        },
                    ],
                    [
                        'attribute' => 'created_at',
                        'label' => 'Создана',
                        'value' => static function ($request) {
                            return Yii::$app->formatter->asDatetime($request->created_at);
                        },
                    ],
                    [
                        'attribute' => 'status',
                        'label' => 'Статус',
                        'value' => static function ($request) {
                            return $request->getStatusLabel();
                        },
                    ],
                    [
                        'class' => 'yii\grid\ActionColumn',
                        'template' => '{view} {update} {cancel}',
                        'buttons' => [
                            'view' => static function ($url, $request) {
                                return Html::a('Просмотр', ['view', 'id' => $request->id], ['class' => 'btn btn-sm btn-outline-secondary']);
                            },
                            'update' => static function ($url, $request) {
                                if ($request->canUserEdit(Yii::$app->user->id)) {
                                    return Html::a('Изменить', ['update', 'id' => $request->id], ['class' => 'btn btn-sm btn-outline-primary']);
                                }
                                return '';
                            },
                            'cancel' => static function ($url, $request) {
                                if ($request->canUserCancel(Yii::$app->user->id)) {
                                    return Html::beginForm(['cancel', 'id' => $request->id], 'post', ['style' => 'display:inline-block'])
                                        . Html::submitButton('Отменить', ['class' => 'btn btn-sm btn-outline-danger', 'data-confirm' => 'Отменить эту заявку?'])
                                        . Html::endForm();
                                }
                                return '';
                            },
                        ],
                    ],
                ],
            ]) ?>
        </div>
    </div>
</div>

