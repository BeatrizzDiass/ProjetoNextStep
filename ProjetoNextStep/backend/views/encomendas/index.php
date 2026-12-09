<?php

use common\models\Encomendas;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Encomendas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="encomendas-index">

    <h1><?= Html::encode($this->title) ?></h1>

<!--    <p>-->
<!--        --><?php //= Html::a('Create Encomendas', ['create'], ['class' => 'btn btn-success']) ?>
<!--    </p>-->


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'dataEncomenda',
            'total',
            [
                'attribute' => 'user_id',
                'label' => 'Utilizador',
                'value' => function (Encomendas $model) {
                    return $model->user->username ?? null;
                },
            ],
            [
                'attribute' => 'metodosPagamento_id',
                'label' => 'Método de Pagamento',
                'value' => function (Encomendas $model) {
                    return $model->metodopagamentos->nome ?? null;
                },
            ],
            'carrinhos_id',
            [
                'class' => ActionColumn::className(),
                'template' => '{view} {delete}',
                'urlCreator' => function ($action, Encomendas $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
