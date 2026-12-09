<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-md-8 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h3 mb-4 text-center"><?= Html::encode($this->title) ?></h1>

                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'password')->passwordInput() ?>

                    <?= $form->field($model, 'rememberMe')->checkbox() ?>

                    <div class="form-group mb-3">
                        <?= Html::submitButton('Login', [
                            'class' => 'btn w-100',
                            'style' => 'background-color: var(--bs-gray-400);',
                            'name' => 'login-button',
                        ]) ?>
                    </div>

                    <div class="text-center small" style="color:#999;">
                        Se te esqueceste da palavra-passe podes <?= Html::a('redefini-la', ['site/request-password-reset']) ?>.
                        <br>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>