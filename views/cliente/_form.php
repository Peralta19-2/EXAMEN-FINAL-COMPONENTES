<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Cliente $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="cliente-form-container py-4">
    <div class="card border shadow-sm rounded-0 bg-white p-4 mx-auto" style="max-width: 600px;">
        
        <?php $form = ActiveForm::begin([
            'id' => 'cliente-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
            ],
        ]); ?>

        <div class="mb-3">
            <?= $form->field($model, 'nombres')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Juan María'
            ])->label('Nombres') ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'apellidos')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Peralta Rojas'
            ])->label('Apellidos') ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'telefono')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. +51 987 654 321'
            ])->label('Teléfono') ?>
        </div>

        <div class="mb-4">
            <?= $form->field($model, 'correo')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. juan.peralta@email.com'
            ])->label('Correo Electrónico') ?>
        </div>

        <div class="form-group mb-0 text-end">
            <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-plus me-1"></i> CREAR CLIENTE' : '<i class="fa-solid fa-save me-1"></i> GUARDAR CAMBIOS', [
                'class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold w-100',
                'style' => 'font-size: 0.8rem;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
