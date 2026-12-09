<?php

/** @var \yii\web\View $this */
/** @var string $content */

use common\widgets\Alert;
use frontend\assets\AppAsset;
use yii\bootstrap5\Breadcrumbs;
use yii\bootstrap5\Html;
use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <?php $this->head() ?>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header>
    <?php
    // Logótipo + nome da loja
    $brand = Html::img('@web/img/logo.png', [
        'alt' => Yii::$app->name,
        'style' => 'height: 60px; width: auto;',
    ]);

    NavBar::begin([
        'brandLabel' => $brand,
        'brandUrl' => Yii::$app->homeUrl,
        'options' => [
            'class' => 'navbar navbar-expand-md navbar-light fixed-top navbarcolor',
            'style' => 'background-color: var(--bs-gray-400);',
        ],
        'innerContainerOptions' => ['class' => 'container'],
    ]);

    // Menu do utilizador (dropdown)
    if (Yii::$app->user->isGuest) {
        $userItem = [
            'label' => '<i class="bi bi-person-circle"></i> User',
            'encode' => false,
            'items' => [
                ['label' => '<i class="bi bi-box-arrow-in-right"></i> Login', 'url' => ['/site/login'], 'encode' => false],
                ['label' => '<i class="bi bi-person-plus"></i> Registar', 'url' => ['/site/signup'], 'encode' => false],
            ],
        ];
    } else {
        $userItem = [
            'label' => '<i class="bi bi-person-circle"></i> ' . Html::encode(Yii::$app->user->identity->username),
            'encode' => false,
            'items' => [
                ['label' => '<i class="bi bi-star"></i> As minhas avaliações', 'url' => ['/avaliacoes/index'], 'encode' => false, 'linkOptions' => ['class' => 'text-dark']],
                ['label' => '<i class="bi bi-chat-dots"></i> Os meus comentários', 'url' => ['/comentarios/index'], 'encode' => false, 'linkOptions' => ['class' => 'text-dark']],
                ['label' => '<i class="bi bi-box-seam"></i> As minhas encomendas', 'url' => ['/encomendas/index'], 'encode' => false, 'linkOptions' => ['class' => 'text-dark']],
                ['label' => '<i class="bi bi-heart"></i> Os meus favoritos', 'url' => ['/favoritos/index'], 'encode' => false, 'linkOptions' => ['class' => 'text-dark']],
                '<hr class="dropdown-divider">',
                Html::beginForm(['/site/logout'], 'post', ['class' => 'px-3'])
                . Html::submitButton(
                    '<i class="bi bi-box-arrow-right"></i> Terminar sessão',
                    ['class' => 'btn btn-link text-decoration-none p-0']
                )
                . Html::endForm(),
            ],
        ];
    }

    $menuItems = [
        ['label' => '<i class="bi bi-house-door"></i> Home', 'url' => ['/site/index'], 'encode' => false],
        ['label' => '<i class="bi bi-info-circle"></i> Sobre', 'url' => ['/site/about'], 'encode' => false],
        $userItem,
        ['label' => '<i class="bi bi-cart3"></i> Carrinho', 'url' => ['/carrinhos/index'], 'encode' => false],    ];

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav ms-auto mb-2 mb-md-0'],
        'items' => $menuItems,
    ]);

    NavBar::end();
    ?>
</header>

<main role="main" class="flex-shrink-0">
    <div class="container">
        <?= Alert::widget() ?>
        <?= $content ?>
    </div>
</main>

<footer class="footer mt-auto py-3 text-muted">
    <div class="container">
        <p class="float-start">&copy; <?= Html::encode(Yii::$app->name) ?> <?= date('Y') ?></p>
        <p class="float-end"><?= Yii::powered() ?></p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage();
