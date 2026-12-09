<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\LinhaCarrinhos $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Linha Carrinhos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="linha-carrinhos-view">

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
            'quantidade',
            'precounitario',
            'total',
            'carrinhos_id',
            [
                'attribute' => 'produtos_id',
                'label' => 'Produto',
                'value' => $model->produtos->nome ?? null,
            ],
        ],
    ]) ?>

</div>
