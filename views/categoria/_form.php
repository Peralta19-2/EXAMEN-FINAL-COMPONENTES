<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Categoria $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="categoria-form-container py-4">
    <div class="card border shadow-sm rounded-0 bg-white p-4 mx-auto" style="max-width: 600px;">
        
        <?php $form = ActiveForm::begin([
            'id' => 'categoria-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
            ],
        ]); ?>

        <div class="mb-3">
            <?= $form->field($model, 'nombre_categoria')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Premium, Deportivo, Floral...'
            ])->label('Nombre de la Categoría') ?>
        </div>

        <div class="mb-4">
            <?= $form->field($model, 'descripcion')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Fragancias de lujo y alta costura...'
            ])->label('Descripción') ?>
        </div>

        <div class="form-group mb-0 text-end">
            <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-plus me-1"></i> CREAR CATEGORÍA' : '<i class="fa-solid fa-save me-1"></i> GUARDAR CAMBIOS', [
                'class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold w-100',
                'style' => 'font-size: 0.8rem;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
