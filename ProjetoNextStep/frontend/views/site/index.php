<?php

/** @var yii\web\View $this */
/** @var common\models\Produto[] $produtos */
/** @var array $marcas */
/** @var array $categorias */
/** @var string|null $q */
/** @var string|null $marcaId */
/** @var string|null $categoriaId */

use yii\bootstrap5\Html;
use yii\helpers\StringHelper;
use yii\helpers\Url;

$this->title = 'Next Step';
?>
<div class="site-index">

    <!-- Pesquisa e filtros -->
    <form method="GET" action="<?= Url::to(['site/index']) ?>" class="mt-5 pt-5">

        <div class="position-relative w-75 mx-auto mb-3">
            <input class="form-control rounded-pill w-100 py-3 ps-4 pe-5"
                   type="text"
                   name="pesquisa"
                   value="<?= Html::encode(Yii::$app->request->get('pesquisa', '')) ?>"
                   placeholder="Pesquise a sapatilha que deseja">
            <button type="submit"
                    class="btn btn-dark rounded-pill py-2 px-4 position-absolute top-0 end-0 me-2"
                    style="margin-top: 7px;">Pesquisar
            </button>
        </div>

        <div class="d-flex justify-content-center w-75 mx-auto">
            <div class="w-50 me-2">
                <select name="categoria" class="form-select rounded-pill py-2" onchange="this.form.submit()">
                    <option value="">Filtrar por categoria</option>
                    <?php foreach($categorias as $categoria): ?>
                        <option value="<?= $categoria->id ?>"
                            <?= Yii::$app->request->get('categoria') == $categoria->id ? 'selected' : '' ?>>
                            <?= $categoria->nome ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="w-50 ms-2">
                <select name="marca" class="form-select rounded-pill py-2" onchange="this.form.submit()">                    <option value="">Filtrar por marcas</option>
                    <?php foreach($marcas as $marca): ?>
                        <option value="<?= $marca->id ?>"
                            <?= Yii::$app->request->get('marca') == $marca->id ? 'selected' : '' ?>>
                            <?= $marca->nome ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

    </form>

    <br><br>
    <!-- Produtos -->
    <?php if (empty($produtos)): ?>
        <div class="alert alert-info">Nenhum produto encontrado.</div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($produtos as $produto): ?>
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
                            <p class="fw-bold mb-0"><?= Yii::$app->formatter->asCurrency($produto->preco, 'EUR') ?></p>
                        </div>
                        <div class="card-footer bg-transparent border-0 pb-3">
                            <?= Html::a('Ver detalhes', ['/produtos/view', 'id' => $produto->id], [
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