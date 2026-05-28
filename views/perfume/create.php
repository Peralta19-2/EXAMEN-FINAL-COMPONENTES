<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Perfume $model */

$this->title = 'Create Perfume';
$this->params['breadcrumbs'][] = ['label' => 'Perfumes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="perfume-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
