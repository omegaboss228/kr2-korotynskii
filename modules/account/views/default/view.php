<?php

use yii\bootstrap5\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\ServiceRequest $model */

$this->title = 'Заявка №' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Мои заявки', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="service-request-view">
    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Назад к списку', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
        <?php if ($model->canUserEdit(Yii::$app->user->id)): ?>
            <?= Html::a('Редактировать', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?php endif; ?>
        <?php if ($model->canUserCancel(Yii::$app->user->id)): ?>
            <?= Html::beginForm(['cancel', 'id' => $model->id], 'post', ['style' => 'display:inline']) ?>
            <?= Html::submitButton('Отменить заявку', [
                'class' => 'btn btn-danger',
                'data-confirm' => 'Вы уверены, что хотите отменить заявку?',
            ]) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'title',
            [
                'label' => 'Профиль',
                'value' => $model->profile->title ?? '',
            ],
            [
                'attribute' => 'description',
                'format' => 'ntext',
                'label' => 'Описание',
            ],
            [
                'attribute' => 'status',
                'value' => $model->getStatusLabel(),
            ],
            [
                'attribute' => 'created_at',
                'value' => Yii::$app->formatter->asDatetime($model->created_at),
            ],
            [
                'attribute' => 'updated_at',
                'value' => Yii::$app->formatter->asDatetime($model->updated_at),
            ],
            [
                'attribute' => 'reject_reason',
                'visible' => (bool) $model->reject_reason,
            ],
        ],
    ]) ?>
</div>

