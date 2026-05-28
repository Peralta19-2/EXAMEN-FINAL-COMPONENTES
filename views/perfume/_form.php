<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Perfume $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="perfume-form-container py-4">
    <div class="card border shadow-sm rounded-0 bg-white p-4 mx-auto" style="max-width: 600px;">
        
        <?php $form = ActiveForm::begin([
            'id' => 'perfume-form',
            'options' => ['enctype' => 'multipart/form-data'],
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
            ],
        ]); ?>

        <div class="mb-3">
            <?= $form->field($model, 'nombre_perfume')->textInput([
                'maxlength' => true,
                'placeholder' => 'Ej. Sauvage, Eros, Good Girl...'
            ])->label('Nombre del Perfume') ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'genero')->dropDownList([
                'Masculino' => 'Masculino',
                'Femenino' => 'Femenino',
                'Unisex' => 'Unisex',
            ], [
                'class' => 'form-select rounded-0 py-2 font-sans',
                'style' => 'border-color: rgba(17,17,17,0.12) !important;',
                'prompt' => 'Seleccione el perfil o género'
            ])->label('Género / Perfil') ?>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'precio')->textInput([
                    'maxlength' => true,
                    'placeholder' => 'Ej. 120.50'
                ])->label('Precio (PEN)') ?>
            </div>
            <div class="col-md-6 mb-3">
                <?= $form->field($model, 'stock')->textInput([
                    'placeholder' => 'Ej. 15'
                ])->label('Stock disponible') ?>
            </div>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'id_categoria')->dropDownList(
                \yii\helpers\ArrayHelper::map(\app\models\Categoria::find()->all(), 'id_categoria', 'nombre_categoria'),
                [
                    'class' => 'form-select rounded-0 py-2 font-sans',
                    'style' => 'border-color: rgba(17,17,17,0.12) !important;',
                    'prompt' => 'Seleccione una Categoría'
                ]
            )->label('Categoría') ?>
        </div>

        <div class="mb-3">
            <?= $form->field($model, 'id_marca')->dropDownList(
                \yii\helpers\ArrayHelper::map(\app\models\Marca::find()->all(), 'id_marca', 'nombre_marca'),
                [
                    'class' => 'form-select rounded-0 py-2 font-sans',
                    'style' => 'border-color: rgba(17,17,17,0.12) !important;',
                    'prompt' => 'Seleccione una Marca'
                ]
            )->label('Marca') ?>
        </div>

        <div class="mb-4">
            <?= $form->field($model, 'foto')->fileInput([
                'class' => 'form-control rounded-0 py-2 font-sans',
                'style' => 'border-color: rgba(17,17,17,0.12) !important;',
            ])->label('Foto del Perfume') ?>
        </div>

        <div class="form-group mb-0 text-end">
            <?= Html::submitButton($model->isNewRecord ? '<i class="fa-solid fa-plus me-1"></i> CREAR FRAGANCIA' : '<i class="fa-solid fa-save me-1"></i> GUARDAR CAMBIOS', [
                'class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold w-100',
                'style' => 'font-size: 0.8rem;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
