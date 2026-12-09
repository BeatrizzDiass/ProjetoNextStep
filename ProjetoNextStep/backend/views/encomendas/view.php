<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Encomendas $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Encomendas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="encomendas-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'dataEncomenda',
            'total',
            [
                'attribute' => 'user_id',
                'label' => 'Utilizador',
                'value' => $model->user->username ?? null,
            ],
            [
                'attribute' => 'metodopagamentos_id',
                'label' => 'Método',
                'value' => $model->metodopagamentos->nome ?? null,
            ],
            'carrinhos_id',
        ],
    ]) ?>

</div>
