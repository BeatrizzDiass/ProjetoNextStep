<?php

/** @var \yii\web\View $this */
/** @var int $carrinhosCount */
/** @var int $categoriasCount */
/** @var int $comentariosCount */
/** @var int $encomendasCount */
/** @var int $favoritosCount */
/** @var int $linhacarrinhosCount */
/** @var int $marcasCount */
/** @var int $metodopagamentosCount */
/** @var int $produtosCount */
/** @var int $userCount */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Página Inicial';
?>

<h2 align="center">
    Bem-vindo ao painel de administrador,
    <span style="color: #3c3fe7;"><?= Html::encode(Yii::$app->user->identity->username) ?></span>!
</h2>
<div class="row">

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 1-->
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $carrinhosCount ?></h3>

                <p>Carrinhos</p>
            </div>
            <i class="bi bi-cart small-box-icon"></i>

            <a href="<?= Url::to(['carrinhos/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 1-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 2-->
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $categoriasCount ?></h3>

                <p>Categorias</p>
            </div>
            <i class="bi bi-tags small-box-icon"></i>

            <a href="<?= Url::to(['categorias/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 2-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 3-->
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3><?= $comentariosCount ?></h3>

                <p>Comentários</p>
            </div>
            <i class="bi bi-chat-dots small-box-icon"></i>

            <a href="<?= Url::to(['comentarios/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 3-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 4-->
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3><?= $encomendasCount ?></h3>

                <p>Encomendas</p>
            </div>
            <i class="bi bi-bag-check small-box-icon"></i>

            <a href="<?= Url::to(['encomendas/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 4-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 5-->
        <div class="small-box text-bg-info">
            <div class="inner">
                <h3><?= $favoritosCount ?></h3>

                <p>Favoritos</p>
            </div>
            <i class="bi bi-heart small-box-icon"></i>

            <a href="<?= Url::to(['favoritos/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 5-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 6-->
        <div class="small-box text-bg-secondary">
            <div class="inner">
                <h3><?= $linhacarrinhosCount ?></h3>

                <p>Linhas de Carrinho</p>
            </div>
            <i class="bi bi-list-ul small-box-icon"></i>

            <a href="<?= Url::to(['linhacarrinhos/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 6-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 7-->
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3><?= $marcasCount ?></h3>

                <p>Marcas</p>
            </div>
            <i class="bi bi-award small-box-icon"></i>

            <a href="<?= Url::to(['marcas/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 7-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 8-->
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3><?= $metodopagamentosCount ?></h3>

                <p>Métodos de Pagamento</p>
            </div>
            <i class="bi bi-credit-card small-box-icon"></i>

            <a href="<?= Url::to(['metodopagamentos/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 8-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 9-->
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3><?= $produtosCount ?></h3>

                <p>Produtos</p>
            </div>
            <i class="bi bi-box-seam small-box-icon"></i>

            <a href="<?= Url::to(['produtos/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 9-->
    </div>

    <div class="col-lg-3 col-6">
        <!--begin::Small Box Widget 10-->
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3><?= $userCount ?></h3>

                <p>Utilizadores</p>
            </div>
            <i class="bi bi-person small-box-icon"></i>

            <a href="<?= Url::to(['user/index']) ?>"
               class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover">
                More info <i class="bi bi-link-45deg"></i>
            </a>
        </div>
        <!--end::Small Box Widget 10-->
    </div>

</div>