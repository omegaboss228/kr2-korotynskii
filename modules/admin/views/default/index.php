<?php

use app\models\ServiceRequest;
use yii\bootstrap5\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Административная панель';
$this->params['breadcrumbs'][] = $this->title;
$statuses = ServiceRequest::statusLabels();
?>

<div class="admin-default-index py-4">
    <h1 class="mb-4"><?= Html::encode($this->title) ?></h1>
    <p class="text-muted">Просматривайте все заявки жильцов и обновляйте их статусы.</p>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'summary' => false,
        'tableOptions' => ['class' => 'table table-striped align-middle'],
        'columns' => [
            'id',
            [
                'label' => 'Заявитель',
                'format' => 'raw',
                'value' => static function (ServiceRequest $model) {
                    return Html::tag('div', Html::encode($model->user->full_name), ['class' => 'fw-semibold'])
                        . Html::tag('div', Html::encode($model->user->phone), ['class' => 'text-muted small'])
                        . Html::tag('div', Html::encode($model->user->email), ['class' => 'text-muted small']);
                },
            ],
            [
                'label' => 'Профиль',
                'value' => static function (ServiceRequest $model) {
                    return $model->profile->title;
                },
            ],
            [
                'attribute' => 'title',
                'label' => 'Описание',
                'format' => 'raw',
                'value' => static function (ServiceRequest $model) {
                    return Html::tag('div', Html::encode($model->title), ['class' => 'fw-semibold'])
                        . Html::tag('div', nl2br(Html::encode($model->description)), ['class' => 'small text-muted']);
                },
            ],
            [
                'attribute' => 'status',
                'label' => 'Статус',
                'format' => 'raw',
                'value' => static function (ServiceRequest $model) {
                    $html = Html::tag('span', $model->getStatusLabel(), ['class' => $model->getStatusBadgeClass()]);
                    if ($model->reject_reason) {
                        $html .= Html::tag('div', 'Причина: ' . Html::encode($model->reject_reason), ['class' => 'text-muted small mt-1']);
                    }
                    return $html;
                },
            ],
            [
                'label' => 'Управление',
                'format' => 'raw',
                'value' => static function (ServiceRequest $model) use ($statuses) {
                    $form = Html::beginForm(['update-status', 'id' => $model->id], 'post', ['class' => 'row g-2 align-items-center admin-status-form']);
                    $form .= Html::dropDownList('status', $model->status, $statuses, [
                        'class' => 'form-select form-select-sm status-select',
                        'data-reason-target' => 'reason-' . $model->id,
                    ]);
                    $form .= Html::textInput('reject_reason', $model->reject_reason, [
                        'class' => 'form-control form-control-sm',
                        'placeholder' => 'Причина отмены',
                        'id' => 'reason-' . $model->id,
                        'disabled' => $model->status !== ServiceRequest::STATUS_CANCELLED,
                        'required' => $model->status === ServiceRequest::STATUS_CANCELLED,
                    ]);
                    $form .= Html::submitButton('Сохранить', ['class' => 'btn btn-sm btn-primary mt-2']);
                    $form .= Html::endForm();
                    return $form;
                },
            ],
        ],
    ]); ?>
</div>

<?php
$this->registerJs(
    <<<JS
document.querySelectorAll('.admin-status-form').forEach(function(form){
    const select = form.querySelector('.status-select');
    if (!select) {return;}
    const reason = form.querySelector('#' + select.dataset.reasonTarget);
    const toggleReason = function () {
        if (select.value === 'cancelled') {
            reason.removeAttribute('disabled');
            reason.setAttribute('required', 'required');
        } else {
            reason.value = '';
            reason.setAttribute('disabled', 'disabled');
            reason.removeAttribute('required');
        }
    };
    toggleReason();
    select.addEventListener('change', toggleReason);
});
JS
);
?>
