<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Perfume $model */

$this->title = 'Update Perfume: ' . $model->id_perfume;
$this->params['breadcrumbs'][] = ['label' => 'Perfumes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id_perfume, 'url' => ['view', 'id_perfume' => $model->id_perfume]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="perfume-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
