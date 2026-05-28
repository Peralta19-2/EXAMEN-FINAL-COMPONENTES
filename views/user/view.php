<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\User $model */

$this->title = 'Detalles de Usuario: ' . $model->username;
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $model->username;
\yii\web\YiiAsset::register($this);
?>
<div class="user-view py-4">

    <!-- Header Block -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        
        <div class="d-flex gap-2">
            <?= Html::a('<i class="fa-solid fa-chevron-left me-1"></i> Volver', ['index'], ['class' => 'btn btn-outline-dark rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
            <?= Html::a('<i class="fa-solid fa-pen me-1"></i> Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-dark rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
            
            <?php if ($model->id !== Yii::$app->user->id): ?>
                <?= Html::a('<i class="fa-solid fa-trash me-1"></i> Eliminar', ['delete', 'id' => $model->id], [
                    'class' => 'btn btn-danger rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold',
                    'style' => 'font-size: 0.75rem;',
                    'data' => [
                        'confirm' => '¿Está seguro de que desea eliminar este usuario?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Detail Table Block -->
    <div class="card border shadow-sm rounded-0 bg-white p-2">
        <div class="table-responsive">
            <?= DetailView::widget([
                'model' => $model,
                'options' => ['class' => 'table table-hover table-custom align-middle mb-0'],
                'attributes' => [
                    [
                        'attribute' => 'id',
                        'label' => 'Identificador',
                        'value' => sprintf('%03d', $model->id),
                        'contentOptions' => ['class' => 'font-sans text-muted'],
                    ],
                    [
                        'attribute' => 'username',
                        'label' => 'Usuario (Login)',
                        'contentOptions' => ['class' => 'fw-bold text-dark fs-5 font-serif'],
                    ],
                    [
                        'attribute' => 'nombre',
                        'label' => 'Nombre',
                    ],
                    [
                        'attribute' => 'apellido',
                        'label' => 'Apellido',
                    ],
                    [
                        'attribute' => 'role',
                        'label' => 'Rol asignado',
                        'format' => 'raw',
                        'value' => function ($model) {
                            $class = strtolower($model->role) === 'admin' ? 'bg-danger text-white' : 'bg-info text-white';
                            return '<span class="badge rounded-pill px-3 py-1 font-sans text-uppercase tracking-wider ' . $class . '" style="font-size: 0.75rem; letter-spacing: 0.05em;">' . Html::encode($model->role) . '</span>';
                        }
                    ],
                ],
            ]) ?>
        </div>
    </div>

</div>
