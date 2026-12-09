<?php

/** @var yii\web\View $this */
/** @var common\models\Avaliacoes[] $avaliacoes */

use yii\bootstrap5\Html;

$this->title = 'As minhas avaliações';
?>
<div class="avaliacoes-index">

    <h1 class="mt-5 mb-4 text-center"> As minhas avaliações</h1>

    <?php if (empty($avaliacoes)): ?>
        <div class="alert alert-info">
            Ainda não avaliaste nenhum produto.
            <?= Html::a('Ver produtos', ['/site/index'], ['class' => 'alert-link']) ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($avaliacoes as $avaliacao): ?>
                <?php $produto = $avaliacao->produtos; ?>
                <?php if ($produto === null) continue; ?>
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
                            <div>
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="bi <?= $i <= $avaliacao->estrela ? 'bi-star-fill' : 'bi-star' ?> text-warning"></i>
                                <?php endfor; ?>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3 d-flex gap-2">
                            <?= Html::a('Ver produto', ['/produtos/view', 'id' => $produto->id], [
                                'class' => 'btn flex-grow-1',
                                'style' => 'background-color: var(--bs-gray-400);'
                            ]) ?>
                            <button type="button" class="btn btn-outline-warning"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editarAvaliacao<?= $avaliacao->id ?>"
                                    title="Editar">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <?= Html::a('<i class="bi bi-trash"></i>', ['/avaliacoes/delete', 'id' => $avaliacao->id], [
                                'class' => 'btn btn-outline-danger',
                                'title' => 'Remover',
                                'data' => [
                                    'method' => 'post',
                                    'confirm' => 'Remover esta avaliação?',
                                ],
                            ]) ?>
                        </div>
                    </div>
                </div>

                <!-- MODAL EDITAR -->
                <div class="modal fade" id="editarAvaliacao<?= $avaliacao->id ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar avaliação</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <?= Html::beginForm(['/avaliacoes/update', 'id' => $avaliacao->id], 'post') ?>
                            <div class="modal-body">
                                <label class="form-label fw-bold">Nova classificação:</label>
                                <select name="estrela" class="form-select" required>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <option value="<?= $i ?>" <?= $avaliacao->estrela == $i ? 'selected' : '' ?>>
                                            <?= $i ?> <?= $i === 1 ? 'estrela' : 'estrelas' ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-warning">Guardar alterações</button>
                            </div>
                            <?= Html::endForm() ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>