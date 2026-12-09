<?php

/** @var yii\web\View $this */
/** @var common\models\Encomendas[] $encomendas */

use yii\bootstrap5\Html;

$this->title = 'As minhas encomendas';
?>
<div class="encomendas-index">

    <h1 class="mt-5 mb-4 text-center">As minhas encomendas</h1>

    <?php if (empty($encomendas)): ?>
        <div class="alert alert-info">
            Ainda não fizeste nenhuma encomenda.
            <?= Html::a('Ver produtos', ['/site/index'], ['class' => 'alert-link']) ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php foreach ($encomendas as $encomenda): ?>
                <?php $linhas = $encomenda->linhacarrinhos; ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Encomenda #<?= $encomenda->id ?></h5>

                            <small class="text-muted d-block mb-3">
                                <i class="bi bi-calendar3 me-1"></i>
                                <?= date('d/m/Y H:i', strtotime($encomenda->dataEncomenda)) ?>
                            </small>

                            <p class="fw-bold mb-3">
                                Total: <?= Yii::$app->formatter->asCurrency($encomenda->total, 'EUR') ?>
                            </p>

                            <?php if (empty($linhas)): ?>
                                <p class="text-muted">Sem produtos associados.</p>
                            <?php else: ?>
                                <ul class="list-unstyled mb-0">
                                    <?php foreach ($linhas as $linha): ?>
                                        <?php $produto = $linha->produtos; ?>
                                        <?php if ($produto === null) continue; ?>
                                        <li class="mb-3">
                                            <div>
                                                <strong>Produto:</strong> <?= Html::encode($produto->nome) ?>
                                            </div>
                                            <div>
                                                <strong>Quantidade:</strong> <?= (int) $linha->quantidade ?>
                                            </div>
                                            <div class="mb-2">
                                                <strong>Preço unitário:</strong> <?= Yii::$app->formatter->asCurrency($produto->preco, 'EUR') ?>
                                            </div>
                                            <?= Html::img(
                                                '/ProjetoNextStep/ProjetoNextStep/backend/web/imgs/' . ($produto->imagem ?: 'sem-imagem.png'),
                                                [
                                                    'class' => 'img-fluid rounded',
                                                    'alt' => $produto->nome,
                                                    'style' => 'height: 120px; object-fit: cover;',
                                                ]
                                            ) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>

                        <div class="card-footer bg-transparent border-0 pb-3">
                            <?= Html::a('Ver detalhes', ['/encomendas/view', 'id' => $encomenda->id], [
                                'class' => 'btn w-100',
            'style' => 'background-color: var(--bs-gray-400);'
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>