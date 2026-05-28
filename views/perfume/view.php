<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Perfume $model */

$this->title = $model->nombre_perfume;
$this->params['breadcrumbs'][] = ['label' => 'Inventario', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);

// Image Resolution
$imagePath = null;
if ($model->foto) {
    $fullUploadedPath = Yii::getAlias('@webroot/uploads/') . $model->foto;
    if (file_exists($fullUploadedPath)) {
        $imagePath = Yii::getAlias('@web/uploads/') . $model->foto;
    }
}
if (!$imagePath) {
    $imageName = strtolower(str_replace(' ', '_', $model->nombre_perfume)) . '.png';
    $fullImagePath = Yii::getAlias('@webroot/images/') . $imageName;
    if (file_exists($fullImagePath)) {
        $imagePath = Yii::getAlias('@web/images/') . $imageName;
    }
}
?>
<div class="perfume-view py-4">

    <!-- Breadcrumb and title block -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        
        <div class="d-flex gap-2">
            <?= Html::a('<i class="fa-solid fa-chevron-left me-1"></i> Volver', ['index'], ['class' => 'btn btn-outline-dark rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
            
            <?php if (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin'): ?>
                <?= Html::a('<i class="fa-solid fa-pen me-1"></i> Editar', ['update', 'id_perfume' => $model->id_perfume], ['class' => 'btn btn-dark rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
                <?= Html::a('<i class="fa-solid fa-trash me-1"></i> Eliminar', ['delete', 'id_perfume' => $model->id_perfume], [
                    'class' => 'btn btn-danger rounded-0 px-3 py-2 text-uppercase tracking-wider font-semibold',
                    'style' => 'font-size: 0.75rem;',
                    'data' => [
                        'confirm' => '¿Está seguro de que desea eliminar esta fragancia?',
                        'method' => 'post',
                    ],
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="row g-4">
        <!-- Image block -->
        <div class="col-lg-4">
            <div class="card border shadow-sm rounded-0 bg-white p-3">
                <div class="card-img-wrapper overflow-hidden d-flex align-items-center justify-content-center" style="background-color: #EBE9E4; height: 350px;">
                    <?php if ($imagePath): ?>
                        <img src="<?= $imagePath ?>" alt="<?= Html::encode($model->nombre_perfume) ?>" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="text-muted d-flex flex-column align-items-center justify-content-center gap-2 py-5">
                            <i class="fa-solid fa-image fs-1" style="font-size: 3rem !important;"></i>
                            <span class="small font-sans text-uppercase tracking-wider" style="font-size: 0.75rem;">Sin Imagen Cargada</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Detail table block -->
        <div class="col-lg-8">
            <div class="table-responsive border rounded bg-white shadow-sm">
                <?= DetailView::widget([
                    'model' => $model,
                    'options' => ['class' => 'table table-hover table-custom align-middle mb-0'],
                    'attributes' => [
                        [
                            'attribute' => 'id_perfume',
                            'label' => 'Identificador',
                            'value' => sprintf('%03d', $model->id_perfume),
                            'contentOptions' => ['class' => 'font-sans text-muted'],
                        ],
                        [
                            'attribute' => 'nombre_perfume',
                            'label' => 'Nombre de Fragancia',
                            'contentOptions' => ['class' => 'font-serif fw-bold text-dark fs-5'],
                        ],
                        [
                            'attribute' => 'genero',
                            'label' => 'Perfil / Género',
                            'format' => 'raw',
                            'value' => function ($model) {
                                $class = strtolower($model->genero) === 'masculino' ? 'border-primary text-primary' : (strtolower($model->genero) === 'femenino' ? 'border-danger text-danger' : 'border-secondary text-secondary');
                                return '<span class="badge border bg-white rounded-pill px-3 py-1 font-sans text-uppercase tracking-wider ' . $class . '" style="font-size: 0.7rem; border-width: 1px !important;">' . Html::encode($model->genero) . '</span>';
                            }
                        ],
                        [
                            'attribute' => 'precio',
                            'label' => 'Precio Venta',
                            'value' => '€ ' . number_format($model->precio, 2),
                            'contentOptions' => ['class' => 'font-semibold text-dark'],
                        ],
                        [
                            'attribute' => 'stock',
                            'label' => 'Cantidad en Stock',
                            'format' => 'raw',
                            'value' => function ($model) {
                                $dotClass = $model->stock > 12 ? 'bg-success' : ($model->stock > 7 ? 'bg-warning' : 'bg-danger');
                                return '<div class="d-flex align-items-center gap-2">' .
                                       '<span class="d-inline-block rounded-circle ' . $dotClass . '" style="width: 8px; height: 8px;"></span>' .
                                       '<span class="font-sans fw-bold">' . $model->stock . ' unidades</span>' .
                                       '</div>';
                            }
                        ],
                        [
                            'attribute' => 'id_categoria',
                            'label' => 'Categoría',
                            'value' => $model->categoria ? $model->categoria->nombre_categoria : null,
                            'contentOptions' => ['class' => 'text-uppercase text-gold font-semibold small'],
                        ],
                        [
                            'attribute' => 'id_marca',
                            'label' => 'Marca / Diseñador',
                            'value' => $model->marca ? $model->marca->nombre_marca : null,
                        ],
                    ],
                ]) ?>
            </div>
        </div>
    </div>

</div>
