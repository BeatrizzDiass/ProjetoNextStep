<?php

/** @var yii\web\View $this */
/** @var common\models\Produtos $produto */
/** @var common\models\Comentarios $novoComentario */
/** @var common\models\Avaliacoes $novaAvaliacao */

use yii\bootstrap5\Html;
use yii\widgets\ActiveForm;
use common\models\Avaliacoes;

$this->title = $produto->nome;
$this->params['breadcrumbs'][] = ['label' => 'Produtos', 'url' => ['/site/index']];
$this->params['breadcrumbs'][] = $produto->nome;

// ID do utilizador autenticado
$userId = Yii::$app->user->isGuest ? null : Yii::$app->user->id;

// Avaliações do produto
$avaliacoes = $produto->avaliacoes;
$totalAvaliacoes = count($avaliacoes);

$media = $totalAvaliacoes
    ? round(array_sum(array_column($avaliacoes, 'estrela')) / $totalAvaliacoes, 1)
    : 0;

// Verificar se o utilizador já avaliou
$minhaAvaliacao = $userId
    ? Avaliacoes::findOne([
        'produtos_id' => $produto->id,
        'user_id' => $userId
    ])
    : null;

// Comentários do produto
$comentarios = $produto->getComentarios()
    ->orderBy(['id' => SORT_DESC])
    ->all();

// Verificar se o produto é favorito do utilizador
$eFavorito = $userId
    ? \common\models\Favoritos::find()
        ->where(['produtos_id' => $produto->id, 'user_id' => $userId])
        ->exists()
    : false;

?>

<div class="produto-view mt-5 pt-4">
    <div class="row g-5">

        <!-- IMAGEM -->
        <div class="col-md-6">
            <?= Html::img(
                '/ProjetoNextStep/ProjetoNextStep/backend/web/imgs/' . ($produto->imagem ?: 'sem-imagem.png'),
                [
                    'class' => 'img-fluid rounded w-100',
                    'alt' => $produto->nome,
                    'style' => 'max-height: 380px; object-fit: contain;',
                ]
            ) ?>
        </div>

        <!-- INFORMAÇÃO DO PRODUTO -->
        <div class="col-md-6">

            <h1 class="h2">
                <?= Html::encode($produto->nome) ?>
            </h1>

            <!-- MARCA E CATEGORIA (escritas) -->
            <ul class="list-unstyled mb-3">

                <?php if ($produto->marcas): ?>
                    <li>
                        <strong>Marca:</strong>
                        <?= Html::encode($produto->marcas->nome) ?>
                    </li>
                <?php endif; ?>

                <?php if ($produto->categorias): ?>
                    <li>
                        <strong>Categoria:</strong>
                        <?= Html::encode($produto->categorias->nome) ?>
                    </li>
                <?php endif; ?>

            </ul>

            <!-- PREÇO -->
            <p class="display-6 fw-bold my-3">
                <?= Yii::$app->formatter->asCurrency($produto->preco, 'EUR') ?>
            </p>

            <!-- CARACTERÍSTICAS -->
            <ul class="list-unstyled mb-3">

                <?php if ($produto->cor): ?>
                    <li>
                        <strong>Cor:</strong>
                        <?= Html::encode($produto->cor) ?>
                    </li>
                <?php endif; ?>

                <?php if ($produto->tamanho): ?>
                    <li>
                        <strong>Tamanho:</strong>
                        <?= Html::encode($produto->tamanho) ?>
                    </li>
                <?php endif; ?>

                <?php if ($produto->material): ?>
                    <li>
                        <strong>Material:</strong>
                        <?= Html::encode($produto->material) ?>
                    </li>
                <?php endif; ?>

            </ul>

            <!-- DESCRIÇÃO -->
            <p class="text-muted">
                <?= nl2br(Html::encode($produto->descricao)) ?>
            </p>

            <hr>

            <!-- ADICIONAR AO CARRINHO -->
            <?= Html::beginForm(['/carrinhos/adicionar'], 'post', [
                'class' => 'mb-3'
            ]) ?>

            <?= Html::hiddenInput('produto_id', $produto->id) ?>

            <div class="row g-2 align-items-center">

                <?php $stock = (int) $produto->stock; ?>

                <?php if ($stock > 0): ?>
                    <div class="col-auto">
                        <?= Html::dropDownList(
                            'quantidade',
                            1,
                            array_combine(range(1, $stock), range(1, $stock)),
                            [
                                'class' => 'form-select',
                                'style' => 'width: 90px;',
                            ]
                        ) ?>
                    </div>
                <?php else: ?>
                    <div class="col-auto">
                        <span class="text-danger">Sem stock</span>
                    </div>
                <?php endif; ?>

                <div class="col">
                    <?= Html::submitButton(
                        '<i class="bi bi-cart-plus"></i> Adicionar ao carrinho',
                        ['class' => 'btn btn-dark btn-lg w-100']
                    ) ?>
                </div>

            </div>

            <?= Html::endForm() ?>

            <!-- FAVORITOS -->
            <div class="mt-4">

                <?php if ($userId): ?>

                    <?= Html::beginForm(['/favoritos/create'], 'post') ?>

                    <?= Html::hiddenInput('produto_id', $produto->id) ?>

                    <?= Html::submitButton(
                        $eFavorito
                            ? '<i class="bi bi-heart-fill me-2"></i>Remover dos favoritos'
                            : '<i class="bi bi-heart me-2"></i>Adicionar aos favoritos',
                        [
                            'class' => ($eFavorito ? 'btn btn-danger' : 'btn btn-outline-danger') . ' w-100',
                        ]
                    ) ?>

                    <?= Html::endForm() ?>

                <?php else: ?>

                    <?= Html::a(
                        '<i class="bi bi-heart me-2"></i>Inicie sessão para adicionar aos favoritos',
                        ['/site/login'],
                        ['class' => 'btn btn-outline-danger w-100']
                    ) ?>

                <?php endif; ?>

            </div>

        </div>
    </div>
</div>


<!-- ====================================== -->
<!-- COMENTÁRIOS -->
<!-- ====================================== -->

<div class="container mt-5">

    <div class="row">

        <div class="col-12">

            <h2 class="mb-4">
                <i class="bi bi-chat-dots me-2"></i>
                Comentários
            </h2>

            <!-- LISTAGEM DOS COMENTÁRIOS -->
            <?php if (!empty($comentarios)): ?>

                <div class="mb-5">

                    <?php foreach ($comentarios as $comentario): ?>

                        <div class="card mb-3">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-start mb-2">

                                    <h6 class="mb-0">

                                        <i class="bi bi-person-circle text-primary me-2"></i>

                                        <?= Html::encode($comentario->user->username ?? 'Utilizador') ?>

                                    </h6>

                                    <?php if ($comentario->hasAttribute('dataCriacao') && $comentario->dataCriacao): ?>

                                        <small class="text-muted">

                                            <i class="bi bi-calendar3 me-1"></i>

                                            <?= date('d/m/Y H:i', strtotime($comentario->dataCriacao)) ?>

                                        </small>

                                    <?php endif; ?>

                                </div>

                                <!-- TEXTO DO COMENTÁRIO -->
                                <p class="mb-0 mt-2">
                                    <?= nl2br(Html::encode($comentario->descricao)) ?>
                                </p>

                                <!-- EDITAR E REMOVER -->
                                <?php if ($userId && $comentario->user_id == $userId): ?>

                                    <div class="mt-2">

                                        <!-- BOTÃO EDITAR -->
                                        <button
                                                type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editarComentario<?= $comentario->id ?>"
                                        >
                                            <i class="bi bi-pencil me-1"></i>
                                            Editar
                                        </button>

                                        <!-- BOTÃO REMOVER -->
                                        <?= Html::a(
                                            '<i class="bi bi-trash me-1"></i>Remover',
                                            ['/comentarios/delete', 'id' => $comentario->id],
                                            [
                                                'class' => 'btn btn-sm btn-outline-danger',
                                                'data' => [
                                                    'confirm' => 'Tem a certeza que deseja remover este comentário?',
                                                    'method' => 'post',
                                                ],
                                            ]
                                        ) ?>

                                    </div>

                                    <!-- MODAL EDITAR COMENTÁRIO -->
                                    <div
                                            class="modal fade"
                                            id="editarComentario<?= $comentario->id ?>"
                                            tabindex="-1"
                                    >

                                        <div class="modal-dialog">

                                            <div class="modal-content">

                                                <div class="modal-header">

                                                    <h5 class="modal-title">
                                                        Editar comentário
                                                    </h5>

                                                    <button
                                                            type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                    ></button>

                                                </div>

                                                <?= Html::beginForm(
                                                    ['/comentarios/update', 'id' => $comentario->id],
                                                    'post'
                                                ) ?>

                                                <div class="modal-body">

                                                    <textarea
                                                            name="descricao"
                                                            class="form-control"
                                                            rows="4"
                                                            maxlength="1000"
                                                            required
                                                    ><?= Html::encode($comentario->descricao) ?></textarea>

                                                </div>

                                                <div class="modal-footer">

                                                    <button
                                                            type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal"
                                                    >
                                                        Cancelar
                                                    </button>

                                                    <button
                                                            type="submit"
                                                            class="btn btn-dark"
                                                    >
                                                        Guardar alterações
                                                    </button>

                                                </div>

                                                <?= Html::endForm() ?>

                                            </div>

                                        </div>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="alert alert-info">

                    <i class="bi bi-info-circle me-2"></i>

                    Ainda não há comentários. Seja o primeiro a comentar este produto!

                </div>

            <?php endif; ?>


            <!-- FORMULÁRIO DE NOVO COMENTÁRIO -->
            <?php if ($userId): ?>

                <div class="card">

                    <div class="card-body">

                        <h5 class="card-title mb-4">

                            <i class="bi bi-pencil-square me-2"></i>

                            Deixe o seu comentário

                        </h5>

                        <?php $form = ActiveForm::begin([
                            'id' => 'comentario-form',
                            'action' => ['/comentarios/create', 'id' => $produto->id],
                            'method' => 'post',
                        ]); ?>

                        <?= $form->field($novoComentario, 'descricao')->textarea([
                            'rows' => 4,
                            'placeholder' => 'Partilhe a sua opinião sobre este produto...',
                            'class' => 'form-control',
                        ])->label('Comentário') ?>

                        <div class="d-grid mt-3">

                            <?= Html::submitButton(
                                '<i class="bi bi-send me-2"></i>Publicar comentário',
                                [
                                    'class' => 'btn btn-dark rounded-pill py-2',
                                ]
                            ) ?>

                        </div>

                        <?php ActiveForm::end(); ?>

                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-warning">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    Por favor,

                    <?= Html::a(
                        'inicie sessão',
                        ['/site/login'],
                        ['class' => 'alert-link']
                    ) ?>

                    para deixar um comentário.

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>


<!-- ====================================== -->
<!-- AVALIAÇÕES -->
<!-- ====================================== -->

<div class="container mt-5 mb-5">

    <div class="row">

        <div class="col-12">

            <h2 class="mb-4">

                <i class="bi bi-star me-2"></i>

                Avaliações

            </h2>


            <!-- LISTAGEM DAS AVALIAÇÕES -->
            <?php if (!empty($avaliacoes)): ?>

                <div class="mb-5">

                    <?php foreach ($avaliacoes as $avaliacao): ?>

                        <div class="card mb-3">

                            <div class="card-body">

                                <div class="d-flex justify-content-between align-items-start mb-2">

                                    <h6 class="mb-0">
                                        <i class="bi bi-person-circle text-primary me-2"></i>
                                        <?= Html::encode($avaliacao->user->username ?? 'Utilizador') ?>
                                    </h6>

                                    <?php if ($avaliacao->hasAttribute('dataCriacao') && $avaliacao->dataCriacao): ?>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($avaliacao->dataCriacao)) ?>
                                        </small>
                                    <?php endif; ?>

                                </div>

                                <!-- ESTRELAS -->
                                <div class="mt-2">

                                    <?php for ($i = 1; $i <= 5; $i++): ?>

                                        <i class="bi <?= $i <= $avaliacao->estrela ? 'bi-star-fill' : 'bi-star' ?> text-warning"></i>

                                    <?php endfor; ?>

                                </div>


                                <!-- EDITAR E REMOVER AVALIAÇÃO -->
                                <?php if ($userId && $avaliacao->user_id == $userId): ?>

                                    <div class="mt-3">

                                        <!-- BOTÃO EDITAR -->
                                        <button
                                                type="button"
                                                class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editarAvaliacao<?= $avaliacao->id ?>"
                                        >
                                            <i class="bi bi-pencil me-1"></i>
                                            Editar
                                        </button>

                                        <!-- BOTÃO REMOVER -->
                                        <?= Html::a(
                                            '<i class="bi bi-trash me-1"></i>Remover',
                                            ['/avaliacoes/delete', 'id' => $avaliacao->id],
                                            [
                                                'class' => 'btn btn-sm btn-outline-danger',
                                                'data' => [
                                                    'confirm' => 'Tem a certeza que deseja remover esta avaliação?',
                                                    'method' => 'post',
                                                ],
                                            ]
                                        ) ?>

                                    </div>


                                    <!-- MODAL EDITAR AVALIAÇÃO -->
                                    <div
                                            class="modal fade"
                                            id="editarAvaliacao<?= $avaliacao->id ?>"
                                            tabindex="-1"
                                    >

                                        <div class="modal-dialog">

                                            <div class="modal-content">

                                                <div class="modal-header">

                                                    <h5 class="modal-title">
                                                        Editar avaliação
                                                    </h5>

                                                    <button
                                                            type="button"
                                                            class="btn-close"
                                                            data-bs-dismiss="modal"
                                                    ></button>

                                                </div>

                                                <?= Html::beginForm(
                                                    ['/avaliacoes/update', 'id' => $avaliacao->id],
                                                    'post'
                                                ) ?>

                                                <div class="modal-body">

                                                    <label class="form-label fw-bold">
                                                        Nova classificação:
                                                    </label>

                                                    <select
                                                            name="estrela"
                                                            class="form-select"
                                                            required
                                                    >

                                                        <?php for ($i = 1; $i <= 5; $i++): ?>

                                                            <option
                                                                    value="<?= $i ?>"
                                                                <?= $avaliacao->estrela == $i ? 'selected' : '' ?>
                                                            >
                                                                <?= $i ?>
                                                                <?= $i === 1 ? 'estrela' : 'estrelas' ?>
                                                            </option>

                                                        <?php endfor; ?>

                                                    </select>

                                                </div>

                                                <div class="modal-footer">

                                                    <button
                                                            type="button"
                                                            class="btn btn-secondary"
                                                            data-bs-dismiss="modal"
                                                    >
                                                        Cancelar
                                                    </button>

                                                    <button
                                                            type="submit"
                                                            class="btn btn-warning"
                                                    >
                                                        <i class="bi bi-star me-1"></i>
                                                        Guardar alterações
                                                    </button>

                                                </div>

                                                <?= Html::endForm() ?>

                                            </div>

                                        </div>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="alert alert-info">

                    <i class="bi bi-info-circle me-2"></i>

                    Ainda não existem avaliações. Seja o primeiro a avaliar este produto!

                </div>

            <?php endif; ?>


            <!-- FORMULÁRIO DE NOVA AVALIAÇÃO -->
            <?php if ($userId): ?>

                <div class="card">

                    <div class="card-body">

                        <h5 class="card-title mb-4">

                            <i class="bi bi-star me-2"></i>

                            Deixe a sua avaliação

                        </h5>

                        <?php $formAvaliacao = ActiveForm::begin([
                            'id' => 'avaliacao-form',
                            'action' => ['/avaliacoes/create', 'id' => $produto->id],
                        ]); ?>


                        <?= $formAvaliacao->field($novaAvaliacao, 'estrela')->dropDownList([

                            1 => ' 1 estrela',
                            2 => ' 2 estrelas',
                            3 => ' 3 estrelas',
                            4 => ' 4 estrelas',
                            5 => ' 5 estrelas',

                        ], [

                            'prompt' => 'Selecione a classificação',
                            'class' => 'form-control',

                        ])->label('Classificação') ?>


                        <div class="d-grid mt-3">

                            <?= Html::submitButton(
                                '<i class="bi bi-send me-2"></i>Publicar avaliação',
                                [
                                    'class' => 'btn btn-warning rounded-pill py-2',
                                ]
                            ) ?>

                        </div>

                        <?php ActiveForm::end(); ?>

                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-warning">

                    <i class="bi bi-exclamation-triangle me-2"></i>

                    Por favor,

                    <?= Html::a(
                        'inicie sessão',
                        ['/site/login'],
                        ['class' => 'alert-link']
                    ) ?>

                    para deixar uma avaliação.

                </div>

            <?php endif; ?>

        </div>

    </div>

</div>