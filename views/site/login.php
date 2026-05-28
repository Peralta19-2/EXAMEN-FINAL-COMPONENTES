<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Acceso al Sistema';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login d-flex align-items-center justify-content-center w-100" style="min-height: 100vh; background-color: var(--luxury-bg); padding: 2rem 0;">
    <div class="card border-0 overflow-hidden shadow-lg rounded-0" style="max-width: 900px; width: 100%;">
        <div class="row g-0">
            <!-- Brand panel -->
            <div class="col-md-6 d-none d-md-flex text-white position-relative" style="background-color: var(--luxury-dark);">
                <div class="d-flex flex-column justify-content-center p-5 w-100 position-relative z-index-2">
                    <div>
                        <h2 class="font-serif fw-normal mb-3" style="font-size: 3rem; letter-spacing: 0.1em;">
                            L'ESSENCE
                        </h2>
                        <p class="font-sans font-weight-light" style="font-size: 1.1rem; opacity: 0.8; letter-spacing: 0.05em; line-height: 1.6;">
                            Acceso exclusivo al sistema de gestión de inventario y administración de alta perfumería.
                        </p>
                    </div>
                </div>
                <!-- Decorative background elements -->
                <div class="position-absolute end-0 bottom-0 opacity-10 font-serif" style="font-size: 15rem; transform: translate(10%, 20%); pointer-events: none; line-height: 1; color: var(--luxury-gold);">✦</div>
            </div>

            <!-- Form panel -->
            <div class="col-md-6 bg-white">
                <div class="p-4 p-lg-5 h-100 d-flex flex-column justify-content-center">
                    <div class="text-center mb-5">
                        <div class="d-md-none mb-3 font-serif fw-normal" style="font-size: 2rem; letter-spacing: 0.1em; color: var(--luxury-dark);">
                            L'ESSENCE
                        </div>
                        <h1 class="h3 font-serif fw-normal mb-2" style="color: var(--luxury-dark);">Bienvenido</h1>
                        <p class="text-muted small font-sans text-uppercase tracking-wider">Ingrese sus credenciales</p>
                    </div>

                    <?php $form = ActiveForm::begin([
                        'id' => 'login-form',
                        'fieldConfig' => [
                            'template' => "{label}\n{input}\n{error}",
                            'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                            'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                            'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
                        ],
                    ]); ?>

                    <div class="mb-4">
                        <?= $form->field($model, 'username')->textInput(['autofocus' => true, 'placeholder' => 'Usuario'])->label('Usuario') ?>
                    </div>

                    <div class="mb-4">
                        <?= $form->field($model, 'password')->passwordInput(['placeholder' => 'Contraseña'])->label('Contraseña') ?>
                    </div>

                    <div class="mb-4 font-sans small">
                        <?= $form->field($model, 'rememberMe')->checkbox([
                            'template' => "<div class=\"form-check d-flex align-items-center gap-2\">\n{input}\n{label}\n{error}\n</div>",
                            'labelOptions' => ['class' => 'form-check-label text-muted m-0 p-0'],
                            'class' => 'form-check-input rounded-0 m-0',
                        ])->label('Recordarme en este equipo') ?>
                    </div>

                    <div class="d-grid mt-5">
                        <?= Html::submitButton(
                            'INGRESAR',
                            [
                                'class' => 'btn btn-dark rounded-0 py-3 text-uppercase tracking-wider font-semibold',
                                'name' => 'login-button',
                                'style' => 'letter-spacing: 0.2em;'
                            ]
                        ) ?>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
