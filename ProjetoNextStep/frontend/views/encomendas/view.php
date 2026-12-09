<?php

/** @var yii\web\View $this */
/** @var common\models\Encomendas $encomenda */

use yii\bootstrap5\Html;

$this->title = 'Encomenda #' . $encomenda->id;
$this->params['breadcrumbs'][] = ['label' => 'As minhas encomendas', 'url' => ['/encomendas/index']];
$this->params['breadcrumbs'][] = $this->title;

$linhas = $encomenda->linhacarrinhos;

// Nome do primeiro produto da encomenda (para o título)
$nomeProduto = '';
foreach ($linhas as $l) {
    if ($l->produtos !== null) {
        $nomeProduto = $l->produtos->nome;
        break;
    }
}
$extra = count($linhas) - 1;
?>
<div class="encomendas-view">

    <h1 class="mt-5 mb-2 text-center">
        <?= Html::encode($this->title) ?>
        <?php if ($nomeProduto !== ''): ?>
            - <?= Html::encode($nomeProduto) ?>
            <?php if ($extra > 0): ?>
                <small class="text-muted fs-5">e mais <?= $extra ?></small>
            <?php endif; ?>
        <?php endif; ?>
    </h1>
    <p class="text-muted mb-4 text-center">
        <i class="bi bi-calendar3 me-1"></i>
        <?= date('d/m/Y H:i', strtotime($encomenda->dataEncomenda)) ?>
        <?php if ($encomenda->metodopagamentos): ?>
            &middot; <i class="bi bi-credit-card me-1"></i>
            <?= Html::encode($encomenda->metodopagamentos->nome ?? '') ?>
        <?php endif; ?>
    </p>

    <?php if (empty($linhas)): ?>
        <div class="alert alert-info">Esta encomenda não tem produtos associados.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Produto</th>
                    <th>Preço</th>
                    <th>Qtd.</th>
                    <th class="text-end">Subtotal</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($linhas as $linha): ?>
                    <?php $produto = $linha->produtos; ?>
                    <?php if ($produto === null) continue; ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center">
                                <?= Html::img(
                                    '/ProjetoNextStep/ProjetoNextStep/backend/web/imgs/' . ($produto->imagem ?: 'sem-imagem.png'),
                                    [
                                        'class' => 'rounded me-3',
                                        'alt' => $produto->nome,
                                        'style' => 'width: 70px; height: 70px; object-fit: cover;',
                                    ]
                                ) ?>
                                <?= Html::a(Html::encode($produto->nome), ['/produtos/view', 'id' => $produto->id]) ?>
                            </div>
                        </td>
                        <td><?= Yii::$app->formatter->asCurrency($produto->preco, 'EUR') ?></td>
                        <td><?= (int) $linha->quantidade ?></td>
                        <td class="text-end">
                            <?= Yii::$app->formatter->asCurrency($produto->preco * $linha->quantidade, 'EUR') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th class="text-end">
                        <?= Yii::$app->formatter->asCurrency($encomenda->total, 'EUR') ?>
                    </th>
                </tr>
                </tfoot>
            </table>
        </div>
    <?php endif; ?>

    <?= Html::a('Voltar', ['/encomendas/index'], ['class' => 'btn btn-outline-secondary']) ?>

</div>