<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\PasswordResetRequestForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Recuperar palavra-passe';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-request-password-reset">
    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-md-8 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h3 mb-2 text-center"><?= Html::encode($this->title) ?></h1>
                    <p class="text-muted text-center mb-4">
                        Indica o teu email. Vamos enviar-te um link para redefinires a palavra-passe.
                    </p>

                    <?php $form = ActiveForm::begin(['id' => 'request-password-reset-form']); ?>

                    <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                    <div class="form-group mb-3">
                        <?= Html::submitButton('Enviar', [
                            'class' => 'btn w-100',
                            'style' => 'background-color: var(--bs-gray-400);',
                        ]) ?>
                    </div>

                    <div class="text-center small" style="color:#999;">
                        Lembraste-te da palavra-passe? <?= Html::a('Inicia sessão', ['site/login']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>