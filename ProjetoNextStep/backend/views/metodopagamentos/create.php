<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\MetodoPagamentos $model */

$this->title = 'Create Metodo Pagamentos';
$this->params['breadcrumbs'][] = ['label' => 'Metodo Pagamentos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="metodo-pagamentos-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
