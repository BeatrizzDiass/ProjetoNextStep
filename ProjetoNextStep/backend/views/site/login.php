<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Login';
?>
<div class="site-login">
    <div class="d-flex justify-content-center align-items-center" style="min-height: 75vh;">
        <div class="card shadow border-0 w-100" style="max-width: 420px;">
            <div class="card-body p-4 p-md-5">

                <!-- Cabeçalho -->
                <div class="text-center mb-4">
                    <h1 class="h3 fw-bold mb-2"><?= Html::encode($this->title) ?></h1>
                    <p class="text-muted mb-0">Please fill out the following fields to login:</p>
                </div>

                <!-- Formulário -->
                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'username')->textInput([
                    'autofocus' => true,
                    'placeholder' => 'Enter your username',
                ]) ?>

                <?= $form->field($model, 'password')->passwordInput([
                    'placeholder' => 'Enter your password',
                ]) ?>

                <?= $form->field($model, 'rememberMe')->checkbox() ?>

                <div class="d-grid mt-4">
                    <?= Html::submitButton('Login', [
                        'class' => 'btn btn-primary btn-lg',
                        'name' => 'login-button',
                    ]) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <!-- Links extra -->
                <div class="text-center mt-4 small">
                    <div class="mb-1">
                        <?= Html::a('Forgot your password?', ['site/request-password-reset']) ?>
                    </div>
                    <div>
                        <?= Html::a('Resend verification email', ['site/resend-verification-email']) ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>