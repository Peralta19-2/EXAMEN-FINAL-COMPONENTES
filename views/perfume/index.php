<?php

use app\models\Perfume;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\PerfumeSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Gestión de Inventario';
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['/perfume/index']];
$this->params['breadcrumbs'][] = 'Inventory';
?>
<div class="perfume-index py-4">

    <!-- Header Block -->
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fa-solid fa-plus me-2"></i> AÑADIR NUEVA FRAGANCIA', ['create'], ['class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
    </div>

    <?= $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-hover table-custom align-middle mb-0'],
        'layout' => "<div class='table-responsive border rounded bg-white shadow-sm'>{items}</div>\n<div class='d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4'><div class='summary text-muted small'>{summary}</div>\n<div class='pager'>{pager}</div></div>",
        'summary' => 'Mostrando {begin}-{end} de {totalCount} items',
        'pager' => [
            'class' => \yii\bootstrap5\LinkPager::class,
            'options' => ['class' => 'pagination pagination-custom mb-0'],
            'prevPageLabel' => '<i class="fa-solid fa-chevron-left"></i>',
            'nextPageLabel' => '<i class="fa-solid fa-chevron-right"></i>',
            'firstPageLabel' => '<i class="fa-solid fa-angles-left"></i>',
            'lastPageLabel' => '<i class="fa-solid fa-angles-right"></i>',
            'linkOptions' => ['class' => 'page-link rounded-0'],
        ],
        'columns' => [
            [
                'attribute' => 'id_perfume',
                'label' => 'ID',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 80px;'],
                'contentOptions' => ['class' => 'align-middle font-sans text-muted'],
                'value' => function ($model) {
                    return sprintf('%03d', $model->id_perfume);
                }
            ],
            [
                'attribute' => 'nombre_perfume',
                'label' => 'Nombre',
                'format' => 'raw',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle'],
                'value' => function ($model) {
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
                    
                    if ($imagePath) {
                        return '<div class="d-flex align-items-center gap-3">' .
                               '<img src="' . $imagePath . '" alt="" class="rounded border shadow-sm bg-white" style="width: 48px; height: 48px; object-fit: cover; border-color: rgba(0,0,0,0.08) !important;">' .
                               '<span class="font-serif fw-bold text-dark" style="font-size: 1.15rem;">' . Html::encode($model->nombre_perfume) . '</span>' .
                               '</div>';
                    } else {
                        return '<div class="d-flex align-items-center gap-3">' .
                               '<div class="rounded border shadow-sm bg-light d-flex align-items-center justify-content-center text-muted" style="width: 48px; height: 48px; font-size: 0.85rem; border-color: rgba(0,0,0,0.08) !important;"><i class="fa-solid fa-image"></i></div>' .
                               '<span class="font-serif fw-bold text-dark" style="font-size: 1.15rem;">' . Html::encode($model->nombre_perfume) . '</span>' .
                               '</div>';
                    }
                }
            ],
            [
                'attribute' => 'genero',
                'label' => 'Perfil',
                'format' => 'raw',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 140px;'],
                'contentOptions' => ['class' => 'align-middle'],
                'filter' => ['Masculino' => 'Masculino', 'Femenino' => 'Femenino', 'Unisex' => 'Unisex'],
                'value' => function ($model) {
                    $class = strtolower($model->genero) === 'masculino' ? 'border-primary text-primary' : (strtolower($model->genero) === 'femenino' ? 'border-danger text-danger' : 'border-secondary text-secondary');
                    return '<span class="badge border bg-white rounded-pill px-3 py-1 font-sans text-uppercase tracking-wider ' . $class . '" style="font-size: 0.65rem; border-width: 1px !important;">' . Html::encode($model->genero) . '</span>';
                }
            ],
            [
                'attribute' => 'precio',
                'label' => 'Precio',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 110px;'],
                'contentOptions' => ['class' => 'align-middle font-semibold'],
                'value' => function ($model) {
                    return '€ ' . number_format($model->precio, 2);
                }
            ],
            [
                'attribute' => 'stock',
                'label' => 'Stock',
                'format' => 'raw',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 100px;'],
                'contentOptions' => ['class' => 'align-middle'],
                'value' => function ($model) {
                    $dotClass = $model->stock > 12 ? 'bg-success' : ($model->stock > 7 ? 'bg-warning' : 'bg-danger');
                    return '<div class="d-flex align-items-center gap-2">' .
                           '<span class="d-inline-block rounded-circle ' . $dotClass . '" style="width: 8px; height: 8px;"></span>' .
                           '<span class="font-sans">' . $model->stock . '</span>' .
                           '</div>';
                }
            ],
            [
                'attribute' => 'id_categoria',
                'label' => 'Categoría',
                'format' => 'raw',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 150px;'],
                'contentOptions' => ['class' => 'align-middle text-uppercase font-semibold text-gold small'],
                'filter' => \yii\helpers\ArrayHelper::map(\app\models\Categoria::find()->all(), 'id_categoria', 'nombre_categoria'),
                'value' => function ($model) {
                    return $model->categoria ? Html::encode($model->categoria->nombre_categoria) : null;
                }
            ],
            [
                'attribute' => 'id_marca',
                'label' => 'Marca',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 150px;'],
                'contentOptions' => ['class' => 'align-middle text-muted'],
                'filter' => \yii\helpers\ArrayHelper::map(\app\models\Marca::find()->all(), 'id_marca', 'nombre_marca'),
                'value' => function ($model) {
                    return $model->marca ? Html::encode($model->marca->nombre_marca) : null;
                }
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'template' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin') ? '{view} {update} {delete}' : '{view}',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans text-center', 'style' => 'width: 140px;'],
                'contentOptions' => ['class' => 'align-middle text-nowrap text-center'],
                'urlCreator' => function ($action, Perfume $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_perfume' => $model->id_perfume]);
                },
                'buttons' => [
                    'view' => function ($url, $model, $key) {
                        return Html::a('<i class="fa-solid fa-eye text-muted hover-dark fs-5"></i>', $url, [
                            'title' => 'Ver',
                            'class' => 'me-3 text-decoration-none',
                        ]);
                    },
                    'update' => function ($url, $model, $key) {
                        return Html::a('<i class="fa-solid fa-pen text-muted hover-dark fs-5"></i>', $url, [
                            'title' => 'Editar',
                            'class' => 'me-3 text-decoration-none',
                        ]);
                    },
                    'delete' => function ($url, $model, $key) {
                        return Html::a('<i class="fa-solid fa-trash text-muted hover-dark fs-5"></i>', $url, [
                            'title' => 'Eliminar',
                            'class' => 'text-decoration-none',
                            'data' => [
                                'confirm' => '¿Está seguro de que desea eliminar este perfume?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
