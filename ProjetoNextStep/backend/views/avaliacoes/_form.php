<?php

use common\models\Produtos;
use common\models\User;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Avaliacoes $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="avaliacoes-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'estrela')->dropDownList([
        1 => '1 estrela',
        2 => '2 estrelas',
        3 => '3 estrelas',
        4 => '4 estrelas',
        5 => '5 estrelas',
    ], ['prompt' => 'Selecione a classificação'])->label('Classificação') ?>

    <?= $form->field($model, 'dataCriacao')->input('date')->label('Data de Criação') ?>

    <?= $form->field($model, 'produtos_id')->dropDownList(
        ArrayHelper::map(Produtos::find()->all(), 'id', 'nome'),
        ['prompt' => 'Selecione um produto']
    )->label('Produto') ?>

    <?= $form->field($model, 'user_id')->dropDownList(
        ArrayHelper::map(User::find()->all(), 'id', 'username'),
        ['prompt' => 'Selecione um utilizador']
    )->label('Utilizador') ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
