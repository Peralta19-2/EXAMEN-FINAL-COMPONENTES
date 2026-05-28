<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */
/** @var yii\widgets\ActiveForm $form */
?><div class="user-form-container py-4">
    <div class="card border shadow-sm rounded-0 bg-white p-4 mx-auto" style="max-width: 600px;">
        
        <?php $form = ActiveForm::begin([
            'id' => 'user-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
            ],
        ]); ?>

        <div class="mb-3">
            <?= $form->field($model, 'username')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. nombreusuario',
            ])->label('Nombre de Usuario (Login)') ?>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'nombre')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Ej. Alejandro',
                ])->label('Nombre') ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'apellido')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Ej. Peralta',
                ])->label('Apellido') ?>
            </div>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'password')->passwordInput([
                'maxlength' => true,
                'placeholder' => $model->isNewRecord ? 'Escribe una contraseña segura' : 'Dejar en blanco para mantener la actual',
            ])->label($model->isNewRecord ? 'Contraseña' : 'Nueva Contraseña (opcional)') ?>
        </div>

        <div class="mb-4">
            <?= $form->field($model, 'role')->dropDownList([
                'admin' => 'Administrador (Acceso Total)',
                'operador' => 'Operador (Solo Ver y Crear)',
            ], [
                'class' => 'form-select rounded-0 py-2 font-sans',
                'style' => 'border-color: rgba(17,17,17,0.12) !important;',
                'prompt' => 'Seleccione el rol de usuario',
            ])->label('Rol / Permisos') ?>
        </div>

        <div class="form-group mb-0 text-end">
            <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-check me-1"></i> CREAR USUARIO' : '<i class="fa-solid fa-save me-1"></i> GUARDAR CAMBIOS', [
                'class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold w-100',
                'style' => 'font-size: 0.8rem;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
