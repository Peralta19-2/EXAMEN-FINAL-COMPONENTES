<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Restablecer Contraseña: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['/perfume/index']];
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Restablecer Contraseña';
?>
<div class="user-reset-password py-4">
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fa-solid fa-arrow-left me-2"></i> VOLVER A LISTADO', ['index'], ['class' => 'btn btn-outline-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
    </div>

    <div class="card border shadow-sm rounded-0 bg-white p-4 mx-auto" style="max-width: 500px;">
        <h4 class="font-serif fw-normal mb-3 text-dark text-center">Escriba la nueva contraseña para <strong><?= Html::encode($model->username) ?></strong></h4>
        <p class="text-muted small text-center mb-4">La contraseña debe ser segura y fácil de recordar para el usuario.</p>
        
        <?php $form = ActiveForm::begin([
            'id' => 'reset-password-form',
            'fieldConfig' => [
                'template' => "{label}\n{input}\n{error}",
                'labelOptions' => ['class' => 'form-label text-uppercase tracking-wider small text-muted font-sans font-semibold mb-1'],
                'inputOptions' => ['class' => 'form-control rounded-0 py-2 font-sans', 'style' => 'border-color: rgba(17,17,17,0.12) !important;'],
                'errorOptions' => ['class' => 'invalid-feedback font-sans small d-block'],
            ],
        ]); ?>

        <div class="mb-4">
            <?= $form->field($model, 'password')->passwordInput([
                'maxlength' => true,
                'placeholder' => 'Escriba la nueva contraseña',
                'autofocus' => true,
            ])->label('Nueva Contraseña') ?>
        </div>

        <div class="form-group mb-0">
            <?= Html::submitButton('<i class="fa-solid fa-key me-1"></i> RESTABLECER CONTRASEÑA', [
                'class' => 'btn btn-warning rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold w-100 text-dark',
                'style' => 'font-size: 0.85rem; font-weight: bold;',
            ]) ?>
        </div>

        <?php ActiveForm::end(); ?>

    </div>
</div>
