<?php

use yii\bootstrap5\Html;
use yii\helpers\ArrayHelper;

$this->title = 'Carrinho';
$total = 0;
?>

    <h1 class="mt-5 mb-4 text-center">Carrinho</h1>

<?php if (empty($linhas)): ?>
    <div class="alert alert-info">O carrinho está vazio.</div>
<?php else: ?>

    <table class="table">
        <tr>
            <th>Produto</th>
            <th>Qtd.</th>
            <th>Subtotal</th>
            <th></th>
        </tr>
        <?php foreach ($linhas as $l): ?>
            <?php $subtotal = $l->total; ?>
            <?php $total += $subtotal; ?>
            <tr>
                <td><?= Html::encode($l->produtos->nome) ?></td>
                <td><?= $l->quantidade ?></td>
                <td><?= Yii::$app->formatter->asCurrency($subtotal, 'EUR') ?></td>
                <td>
                    <?= Html::a('Remover', ['remover', 'id' => $l->id], [
                        'class' => 'btn btn-sm btn-danger',
                        'data-method' => 'post',
                    ]) ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <tr>
            <th colspan="2">Total</th>
            <th><?= Yii::$app->formatter->asCurrency($total, 'EUR') ?></th>
            <th></th>
        </tr>
    </table>

    <?= Html::beginForm(['finalizar'], 'post') ?>

    <?= Html::dropDownList(
        'metodopagamentos_id',
        null,
        ArrayHelper::map($metodos, 'id', 'nome'),
        ['class' => 'form-select mb-3', 'prompt' => 'Escolha o método de pagamento', 'required' => true]
    ) ?>

    <?= Html::submitButton('Finalizar encomenda', ['class' => 'btn btn-dark w-100']) ?>

    <?= Html::endForm() ?>

<?php endif; ?>