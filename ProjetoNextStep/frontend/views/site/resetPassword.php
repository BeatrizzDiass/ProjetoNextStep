<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ResetPasswordForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Redefinir palavra-passe';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-reset-password">
    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-md-8 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h3 mb-2 text-center"><?= Html::encode($this->title) ?></h1>
                    <p class="text-muted text-center mb-4">Escolhe a tua nova palavra-passe.</p>

                    <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                    <?= $form->field($model, 'password')->passwordInput(['autofocus' => true]) ?>

                    <div class="form-group">
                        <?= Html::submitButton('Guardar', [
                            'class' => 'btn w-100',
                            'style' => 'background-color: var(--bs-gray-400);',
                        ]) ?>                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>