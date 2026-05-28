<?php

use app\models\Cliente;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ClienteSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Clientes';
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['/perfume/index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cliente-index py-4">

    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fa-solid fa-plus me-2"></i> CREAR CLIENTE', ['create'], ['class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
    </div>

    <?= $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-hover table-custom align-middle mb-0'],
        'layout' => "<div class='table-responsive border rounded bg-white shadow-sm'>{items}</div>\n<div class='d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4'><div class='summary text-muted small'>{summary}</div>\n<div class='pager'>{pager}</div></div>",
        'summary' => 'Mostrando {begin}-{end} de {totalCount} clientes',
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
                'attribute' => 'id_cliente',
                'label' => 'ID',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 80px;'],
                'contentOptions' => ['class' => 'align-middle font-sans text-muted'],
                'value' => function ($model) {
                    return sprintf('%03d', $model->id_cliente);
                }
            ],
            [
                'attribute' => 'nombres',
                'label' => 'Nombres',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-dark fw-semibold'],
            ],
            [
                'attribute' => 'apellidos',
                'label' => 'Apellidos',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-dark fw-semibold'],
            ],
            [
                'attribute' => 'telefono',
                'label' => 'Teléfono',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-muted'],
            ],
            [
                'attribute' => 'correo',
                'label' => 'Correo Electrónico',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-muted'],
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans text-center', 'style' => 'width: 140px;'],
                'contentOptions' => ['class' => 'align-middle text-nowrap text-center'],
                'template' => (!Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin') ? '{view} {update} {delete}' : '{view}',
                'urlCreator' => function ($action, Cliente $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id_cliente' => $model->id_cliente]);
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
                                'confirm' => '¿Está seguro de que desea eliminar este cliente?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
