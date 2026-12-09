<?php

/** @var \yii\web\View $this */
/** @var string $content */

use backend\assets\AppAsset;
use common\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

use yii\helpers\Url;

AppAsset::register($this);
?>
<?php $this->beginPage() ?>
    <!DOCTYPE html>
    <html lang="<?= Yii::$app->language ?>" class="h-100">

    <head>
        <meta charset="<?= Yii::$app->charset ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <?php $this->registerCsrfMetaTags() ?>
        <title><?= Html::encode($this->title) ?></title>
        <?php $this->head() ?>
    </head>

    <body class="d-flex flex-column h-100">
    <?php $this->beginBody() ?>

    <header>

    </header>

    <div class="app-wrapper">
        <!--begin::Header-->
        <nav class="app-header navbar navbar-expand bg-body">
            <!--begin::Container-->
            <div class="container-fluid">
                <!--begin::Start Navbar Links-->
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                            <i class="bi bi-list"></i>
                        </a>
                    </li>
                </ul>
                <!--end::Start Navbar Links-->

                <!--begin::End Navbar Links-->
                <ul class="navbar-nav ms-auto">
                    <!--begin::Navbar Search-->
                    <!--end::Navbar Search-->

                    <!--begin::User Menu Dropdown-->
                    <li class="nav-item dropdown user-menu">
                        <a href="<?= Url::to(['user/index']) ?>" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person small-box-icon"></i>

                            <span class="d-none d-md-inline"><?= Html::encode(Yii::$app->user->identity->username) ?></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                            <!--begin::User Image-->
                            <li class="user-header text-bg-primary">
                                <i class="bi bi-person small-box-icon"></i>
                                <p>
                                    <?= Html::encode(Yii::$app->user->identity->username) ?>
                                </p>
                            </li>
                            <!--begin::Menu Footer-->
                            <li class="user-footer">
                                <a href="<?= Url::to(['user/index']) ?>" class="btn btn-outline-secondary">Profile</a>
                                <?= Html::beginForm(['/site/logout'], 'post', ['class' => 'd-inline float-end']) ?>
                                <?= Html::submitButton('Sign out', ['class' => 'btn btn-outline-danger']) ?>
                                <?= Html::endForm() ?>
                            </li>
                            <!--end::Menu Footer-->
                        </ul>
                    </li>
                    <!--end::User Menu Dropdown-->
                </ul>
                <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
        </nav>
        <!--end::Header-->
        <!--begin::Sidebar-->
        <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
            <!--begin::Sidebar Brand-->
            <div class="sidebar-brand">
                <!--begin::Brand Link-->
                <a href="<?= Url::to(['site/index']) ?>" class="brand-link">
                    <!--begin::Brand Image-->
                    <img src="<?= Yii::getAlias('@web') ?>/imgs/logo.png" alt="AdminLTE Logo"
                         class="brand-image img-circle elevation-3" style="opacity: .8">

                    <!--end::Brand Image-->
                    <!--begin::Brand Text-->
                    <span class="brand-text fw-light">Next Step</span>
                    <!--end::Brand Text-->
                </a>
                <!--end::Brand Link-->
            </div>
            <!--end::Sidebar Brand-->
            <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
                <nav class="mt-2">
                    <!--begin::Sidebar Menu-->
                    <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation"
                        aria-label="Main navigation" data-accordion="false" id="navigation">

                        <li class="nav-item menu-open">
                            <a href="<?= Url::to(['site/index']) ?>" class="nav-link active">
                                <i class="nav-icon bi bi-speedometer"></i>
                                <p>
                                    Página Inicial
                                </p>
                            </a>
                        </li>

                        <li class="nav-header">Gestão de dados</li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['carrinhos/index']) ?>" class="nav-link">
                                <i class="bi bi-cart"></i>
                                <p>
                                    Carrinhos
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['categorias/index']) ?>" class="nav-link">
                                <i class="bi bi-inbox"></i>
                                <p>
                                    Categorias
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['comentarios/index']) ?>" class="nav-link">
                                <i class="bi bi-chat-left-dots"></i>
                                <p>
                                    Comentários
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['avaliacoes/index']) ?>" class="nav-link">
                                <i class="bi bi-star"></i>
                                <p>
                                    Avaliações
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['encomendas/index']) ?>" class="nav-link">
                                <i class="bi bi-bag-check"></i>
                                <p>
                                    Encomendas
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['favoritos/index']) ?>" class="nav-link">
                                <i class="bi bi-bookmark"></i>
                                <p>
                                    Favoritos
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['linhacarrinhos/index']) ?>" class="nav-link">
                                <i class="bi bi-list-ul"></i>
                                <p>
                                    Linhas de Carrinho
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['marcas/index']) ?>" class="nav-link">
                                <i class="bi bi-award"></i>
                                <p>
                                    Marcas
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['metodopagamentos/index']) ?>" class="nav-link">
                                <i class="bi bi-wallet2"></i>
                                <p>
                                    Métodos de Pagamento
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['produtos/index']) ?>" class="nav-link">
                                <i class="bi bi-box-seam"></i>
                                <p>
                                    Produtos
                                </p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= Url::to(['user/index']) ?>" class="nav-link">
                                <i class="nav-icon bi bi-people"></i>
                                <p>
                                    Users
                                </p>
                            </a>
                        </li>
                    </ul>
                    <!--end::Sidebar Menu-->
                </nav>
            </div>
            <!--end::Sidebar Wrapper-->
        </aside>
        <!--end::Sidebar-->
        <!--begin::App Main-->
        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <?= Breadcrumbs::widget([
                        'links' => $this->params['breadcrumbs'] ?? [],
                    ]) ?>
                </div>
            </div>
            <div class="app-content">
                <div class="container-fluid">
                    <?= Alert::widget() ?>
                    <?= $content ?>
                </div>
            </div>
        </main>
        <!--end::App Main-->
        <!--begin::Footer-->
        <footer class="app-footer">
            <!--begin::To the end-->
            <div class="float-end d-none d-sm-inline">Anything you want</div>
            <!--end::To the end-->
            <!--begin::Copyright-->
            <strong>
                Copyright &copy; 2014-2026&nbsp;
                <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
            </strong>
            All rights reserved.
            <!--end::Copyright-->
        </footer>
        <!--end::Footer-->
    </div>






    <?php $this->endBody() ?>
    </body>

    </html>
<?php $this->endPage();