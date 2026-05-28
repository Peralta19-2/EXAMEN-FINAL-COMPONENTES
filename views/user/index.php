<?php

use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\UserSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Gestión de Usuarios';
$this->params['breadcrumbs'][] = ['label' => 'Admin', 'url' => ['/perfume/index']];
$this->params['breadcrumbs'][] = 'Usuarios';
?>
<div class="user-index py-4">

    <!-- Header Block -->
    <div class="d-flex justify-content-between align-items-center mb-5 flex-wrap gap-3">
        <h1 class="display-6 font-serif fw-normal mb-0"><?= Html::encode($this->title) ?></h1>
        <?= Html::a('<i class="fa-solid fa-plus me-2"></i> AÑADIR NUEVO USUARIO', ['create'], ['class' => 'btn btn-dark rounded-0 px-4 py-2 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.8rem;']) ?>
    </div>

    <?= $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'tableOptions' => ['class' => 'table table-hover table-custom align-middle mb-0'],
        'layout' => "<div class='table-responsive border rounded bg-white shadow-sm'>{items}</div>\n<div class='d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4'><div class='summary text-muted small'>{summary}</div>\n<div class='pager'>{pager}</div></div>",
        'summary' => 'Mostrando {begin}-{end} de {totalCount} usuarios',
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
                'attribute' => 'id',
                'label' => 'ID',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 80px;'],
                'contentOptions' => ['class' => 'align-middle font-sans text-muted'],
                'value' => function ($model) {
                    return sprintf('%03d', $model->id);
                }
            ],
            [
                'attribute' => 'username',
                'label' => 'Usuario',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle fw-semibold text-dark'],
            ],
            [
                'attribute' => 'nombre',
                'label' => 'Nombre',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-muted'],
            ],
            [
                'attribute' => 'apellido',
                'label' => 'Apellido',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans'],
                'contentOptions' => ['class' => 'align-middle text-muted'],
            ],
            [
                'attribute' => 'role',
                'label' => 'Rol',
                'format' => 'raw',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans', 'style' => 'width: 140px;'],
                'contentOptions' => ['class' => 'align-middle'],
                'filter' => ['admin' => 'Admin', 'operador' => 'Operador'],
                'value' => function ($model) {
                    $class = strtolower($model->role) === 'admin' ? 'bg-danger text-white' : 'bg-info text-white';
                    return '<span class="badge rounded-pill px-3 py-1 font-sans text-uppercase tracking-wider ' . $class . '" style="font-size: 0.65rem; letter-spacing: 0.05em;">' . Html::encode($model->role) . '</span>';
                }
            ],
            [
                'class' => ActionColumn::className(),
                'header' => 'Acciones',
                'headerOptions' => ['class' => 'text-uppercase tracking-wider small text-muted font-sans text-center', 'style' => 'width: 180px;'],
                'contentOptions' => ['class' => 'align-middle text-nowrap text-center'],
                'template' => '{view} {update} {delete} {reset-password}',
                'urlCreator' => function ($action, User $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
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
                        if ($model->id === Yii::$app->user->id) {
                            return '<span class="text-muted me-3" title="No puedes eliminar tu propio usuario"><i class="fa-solid fa-trash opacity-25 fs-5"></i></span>';
                        }
                        return Html::a('<i class="fa-solid fa-trash text-muted hover-dark fs-5"></i>', $url, [
                            'title' => 'Eliminar',
                            'class' => 'text-decoration-none me-3',
                            'data' => [
                                'confirm' => '¿Está seguro de que desea eliminar este usuario?',
                                'method' => 'post',
                            ],
                        ]);
                    },
                    'reset-password' => function ($url, $model, $key) {
                        return Html::a('<i class="fa-solid fa-key" style="font-size: 0.9rem;"></i>', Url::toRoute(['reset-password', 'id' => $model->id]), [
                            'title' => 'Restablecer Contraseña',
                            'class' => 'd-inline-flex align-items-center justify-content-center btn btn-warning rounded-circle p-0 text-dark',
                            'style' => 'width: 32px; height: 32px; font-weight: bold;',
                        ]);
                    },
                ],
            ],
        ],
    ]); ?>

</div>
