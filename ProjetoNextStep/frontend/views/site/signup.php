<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\Html;
use yii\bootstrap5\ActiveForm;

$this->title = 'Registar';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup">
    <div class="row justify-content-center mt-5 pt-5">
        <div class="col-md-8 col-lg-5">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <h1 class="h3 mb-4 text-center"><?= Html::encode($this->title) ?></h1>

                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

                    <?= $form->field($model, 'username')->textInput(['autofocus' => true]) ?>

                    <?= $form->field($model, 'email') ?>

                    <?= $form->field($model, 'password')->passwordInput() ?>

                    <div class="form-group mb-3">
                        <?= Html::submitButton('Registar', [
                            'class' => 'btn w-100',
                            'style' => 'background-color: var(--bs-gray-400);',
                            'name' => 'signup-button',
                        ]) ?>
                    </div>

                    <div class="text-center small" style="color:#999;">
                        Já tens conta? <?= Html::a('Inicia sessão', ['site/login']) ?>
                    </div>

                    <?php ActiveForm::end(); ?>

                </div>
            </div>

        </div>
    </div>
</div>