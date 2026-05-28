<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\CategoriaSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="categoria-search-container mb-4">
    <div class="card border-0 rounded-0 shadow-sm bg-white p-3">
        <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
            'options' => ['class' => 'd-flex gap-3 align-items-center flex-wrap m-0'],
        ]); ?>

        <div class="flex-grow-1 min-width-200">
            <?= $form->field($model, 'nombre_categoria', [
                'options' => ['class' => 'm-0'],
                'template' => '<div class="input-group"><span class="input-group-text bg-transparent border-end-0 rounded-0" style="border-color: rgba(17,17,17,0.12) !important;"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>{input}</div>',
                'inputOptions' => [
                    'class' => 'form-control border-start-0 rounded-0 py-2 font-sans',
                    'style' => 'border-color: rgba(17,17,17,0.12) !important;',
                    'placeholder' => 'Buscar categoría por nombre...',
                ]
            ])->label(false) ?>
        </div>

        <div>
            <?= Html::submitButton('<i class="fa-solid fa-magnifying-glass me-1"></i> Buscar', ['class' => 'btn btn-dark rounded-0 px-4 py-2 font-sans text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
            <?= Html::a('Limpiar', ['index'], ['class' => 'btn btn-outline-secondary rounded-0 px-4 py-2 font-sans text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
