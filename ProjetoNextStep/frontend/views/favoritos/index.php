<?php

/** @var yii\web\View $this */
/** @var common\models\Favorito[] $favoritos */

use yii\bootstrap5\Html;
use yii\helpers\StringHelper;

$this->title = 'Os meus favoritos';
$imgUrl = Yii::getAlias('@web') . '/imgs/';?>
<div class="favoritos-index">

    <h1 class="mt-5 mb-4 text-center">Os meus favoritos</h1>

    <?php if (empty($favoritos)): ?>
        <div class="alert alert-info">
            Ainda não tens produtos nos favoritos.
            <?= Html::a('Ver produtos', ['/site/index'], ['class' => 'alert-link']) ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($favoritos as $favorito): ?>
                <?php $produto = $favorito->produtos; ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <?= Html::img(
                            '/ProjetoNextStep/ProjetoNextStep/backend/web/imgs/' . ($produto->imagem ?: 'sem-imagem.png'),
                            [
                                'class' => 'card-img-top',
                                'alt' => $produto->nome,
                                'style' => 'height: 220px; object-fit: cover;',
                            ]
                        ) ?>
                        <div class="card-body">
                            <h5 class="card-title"><?= Html::encode($produto->nome) ?></h5>
                            <p class="card-text text-muted">
                                <?= Html::encode(StringHelper::truncate($produto->descricao, 80)) ?>
                            </p>
                            <p class="fw-bold mb-0">
                                <?= Yii::$app->formatter->asCurrency($produto->preco, 'EUR') ?>
                            </p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3 d-flex gap-2">
                            <?= Html::a('Ver detalhes', ['/produtos/view', 'id' => $produto->id], [
                                'class' => 'btn flex-grow-1',
                                'style' => 'background-color: var(--bs-gray-400);'
                            ]) ?>
                            <?= Html::a('<i class="bi bi-heartbreak"></i>', ['/favoritos/delete', 'id' => $favorito->id], [
                                'class' => 'btn btn-outline-danger',
                                'title' => 'Remover dos favoritos',
                                'data' => [
                                    'method' => 'post',
                                    'confirm' => 'Remover este produto dos favoritos?',
                                ],
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
