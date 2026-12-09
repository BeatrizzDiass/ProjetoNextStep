<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;

$this->title = $name;
?>
<div class="site-error">
    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm">
                <div class="card-body p-4 text-center">

                    <h1 class="h3 mb-4"><?= Html::encode($this->title) ?></h1>

                    <div class="alert alert-danger">
                        <?= nl2br(Html::encode($message)) ?>
                    </div>

                    <p class="text-muted small mb-4">
                        O erro acima ocorreu enquanto o servidor processava o teu pedido.
                        <br>
                        Contacta-nos se achares que se trata de um erro do servidor. Obrigado.
                    </p>

                    <?= Html::a('Voltar à página inicial', ['/site/index'], ['class' => 'btn btn-dark w-100']) ?>

                </div>
            </div>

        </div>
    </div>
</div>