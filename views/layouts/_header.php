<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\bootstrap5\Nav;
use yii\bootstrap5\NavBar;
use yii\helpers\Html;

$items = [
    [
        'label' => 'Home',
        'url' => ['/site/index'],
    ],
    [
        'label' => 'Tablas',
        'items' => [
            ['label' => '<i class="fa-solid fa-bottle-droplet me-2"></i> Perfumes', 'url' => ['/perfume/index']],
            ['label' => '<i class="fa-solid fa-copyright me-2"></i> Marcas', 'url' => ['/marca/index']],
            ['label' => '<i class="fa-solid fa-list me-2"></i> Categorías', 'url' => ['/categoria/index']],
            ['label' => '<i class="fa-solid fa-user-group me-2"></i> Clientes', 'url' => ['/cliente/index']],
            ['label' => '<i class="fa-solid fa-users me-2"></i> Usuarios', 'url' => ['/user/index'], 'visible' => !Yii::$app->user->isGuest && Yii::$app->user->identity->role === 'admin'],
        ],
    ],
   
    [
        'label' => 'Login',
        'url' => ['/site/login'],
        'visible' => Yii::$app->user->isGuest,
    ],
    [
        'label' => !Yii::$app->user->isGuest ? '<i class="fa-solid fa-circle-user me-1 text-gold"></i> ' . Html::encode(Yii::$app->user->identity->nombre . ' ' . Yii::$app->user->identity->apellido . ' (' . ucfirst(Yii::$app->user->identity->role) . ')') . ' <span class="text-muted ms-2">| Logout</span>' : 'Logout',
        'url' => ['/site/logout'],
        'linkOptions' => [
            'data-method' => 'post',
            'class' => 'nav-link logout',
        ],
        'visible' => !Yii::$app->user->isGuest,
    ],
];

?>
<header id="header">
    <?php NavBar::begin(
        [
            'brandLabel' => "L'ESSENCE",
            'brandUrl' => Yii::$app->homeUrl,
            'options' => ['class' => 'navbar-expand-md navbar-light bg-light-beige sticky-top py-3 px-md-4 border-bottom']
        ],
    ) ?>
    <?= Nav::widget(
        [
            'options' => ['class' => 'navbar-nav mx-auto text-uppercase tracking-wider'],
            'encodeLabels' => false,
            'items' => $items,
        ],
    ) ?>
    <?php NavBar::end() ?>
</header>
