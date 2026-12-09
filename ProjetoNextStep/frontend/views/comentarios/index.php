<?php

/** @var yii\web\View $this */
/** @var common\models\Comentarios[] $comentarios */

use yii\bootstrap5\Html;

$this->title = 'Os meus comentários';
?>
<div class="comentarios-index">

    <h1 class="mt-5 mb-4 text-center">Os meus comentários</h1>

    <?php if (empty($comentarios)): ?>
        <div class="alert alert-info">
            Ainda não comentaste nenhum produto.
            <?= Html::a('Ver produtos', ['/site/index'], ['class' => 'alert-link']) ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-md-2 g-4">
            <?php foreach ($comentarios as $comentario): ?>
                <?php $produto = $comentario->produtos; ?>
                <?php if ($produto === null) continue; ?>
                <div class="col">
                    <div class="card h-100 shadow-sm">
                        <div class="row g-0 h-100">
                            <div class="col-4">
                                <?= Html::img(
                                    '/ProjetoNextStep/ProjetoNextStep/backend/web/imgs/' . ($produto->imagem ?: 'sem-imagem.png'),
                                    [
                                        'class' => 'card-img-top',
                                        'alt' => $produto->nome,
                                        'style' => 'height: 220px; object-fit: cover;',
                                    ]
                                ) ?>
                            </div>
                            <div class="col-8 d-flex flex-column">
                                <div class="card-body">
                                    <h5 class="card-title mb-1"><?= Html::encode($produto->nome) ?></h5>
                                    <?php if ($comentario->hasAttribute('dataCriacao') && $comentario->dataCriacao): ?>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= date('d/m/Y H:i', strtotime($comentario->dataCriacao)) ?>
                                        </small>
                                    <?php endif; ?>
                                    <p class="card-text mt-2">
                                        <?= nl2br(Html::encode($comentario->descricao)) ?>
                                    </p>
                                </div>
                                <div class="card-footer bg-transparent border-0 d-flex gap-2">
                                    <?= Html::a('Ver produto', ['/produtos/view', 'id' => $produto->id], [
                                        'class' => 'btn flex-grow-1',
                                        'style' => 'background-color: var(--bs-gray-400);'
                                    ]) ?>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editarComentario<?= $comentario->id ?>"
                                            title="Editar">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <?= Html::a('<i class="bi bi-trash"></i>', ['/comentarios/delete', 'id' => $comentario->id], [
                                        'class' => 'btn btn-sm btn-outline-danger',
                                        'title' => 'Remover',
                                        'data' => [
                                            'method' => 'post',
                                            'confirm' => 'Remover este comentário?',
                                        ],
                                    ]) ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL EDITAR -->
                <div class="modal fade" id="editarComentario<?= $comentario->id ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar comentário</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <?= Html::beginForm(['/comentarios/update', 'id' => $comentario->id], 'post') ?>
                            <div class="modal-body">
                                <textarea name="descricao" class="form-control" rows="4"
                                          maxlength="1000" required><?= Html::encode($comentario->descricao) ?></textarea>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-dark">Guardar alterações</button>
                            </div>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>