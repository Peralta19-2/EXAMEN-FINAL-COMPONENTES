<?php

/** @var yii\web\View $this */
/** @var app\models\Perfume[] $perfumes */
/** @var int $perfumesCount */
/** @var int $marcasCount */
/** @var int $categoriasCount */
/** @var int $clientesCount */

use yii\helpers\Html;

$this->title = "L'ESSENCE | Panel de Control";
?>
<div class="site-index py-5">
    <div class="container">
        
        <!-- Welcome Banner -->
        <div class="welcome-banner p-5 mb-5 rounded shadow-sm border bg-white position-relative overflow-hidden">
            <div class="position-relative z-index-2">
                <span class="text-uppercase tracking-widest text-gold font-sans small mb-2 d-block" style="font-size: 0.75rem; font-weight: 600;">Sistema de Administración</span>
                <h1 class="display-5 font-serif fw-normal mb-3 text-dark">Gestión de Perfumería L'ESSENCE</h1>
                <p class="lead text-muted max-w-lg mb-0 font-sans" style="font-size: 1rem;">Bienvenido al panel de control de inventario. Aquí puede administrar perfumes, marcas, categorías de fragancias y clientes registrados.</p>
            </div>
            <!-- Decorative icon -->
            <div class="position-absolute end-0 bottom-0 opacity-10 font-serif" style="font-size: 15rem; transform: translate(20%, 30%); pointer-events: none; line-height: 1; color: var(--luxury-gold);">✦</div>
        </div>

        <!-- Dashboard Cards Metrics -->
        <div class="row g-4 mb-5">
            <!-- Perfumes Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border shadow-sm rounded-0 bg-white dashboard-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="fs-4 text-gold"><i class="fa-solid fa-bottle-droplet"></i></span>
                            <span class="badge bg-light text-dark font-sans tracking-wide text-uppercase" style="font-size: 0.65rem;">Tabla</span>
                        </div>
                        <h3 class="card-title h6 text-muted text-uppercase tracking-wider font-sans mb-1" style="font-size: 0.7rem; font-weight: 600;">Perfumes</h3>
                        <div class="display-5 fw-bold font-sans mb-3 text-dark" style="font-size: 2.2rem; font-weight: 700;"><?= $perfumesCount ?></div>
                        <?= Html::a('Ver Catálogo <i class="fa-solid fa-arrow-right ms-1"></i>', ['/perfume/index'], ['class' => 'btn btn-outline-dark btn-sm rounded-0 w-100 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
                    </div>
                </div>
            </div>

            <!-- Marcas Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border shadow-sm rounded-0 bg-white dashboard-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="fs-4 text-gold"><i class="fa-solid fa-copyright"></i></span>
                            <span class="badge bg-light text-dark font-sans tracking-wide text-uppercase" style="font-size: 0.65rem;">Tabla</span>
                        </div>
                        <h3 class="card-title h6 text-muted text-uppercase tracking-wider font-sans mb-1" style="font-size: 0.7rem; font-weight: 600;">Marcas</h3>
                        <div class="display-5 fw-bold font-sans mb-3 text-dark" style="font-size: 2.2rem; font-weight: 700;"><?= $marcasCount ?></div>
                        <?= Html::a('Ver Marcas <i class="fa-solid fa-arrow-right ms-1"></i>', ['/marca/index'], ['class' => 'btn btn-outline-dark btn-sm rounded-0 w-100 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
                    </div>
                </div>
            </div>

            <!-- Categorías Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border shadow-sm rounded-0 bg-white dashboard-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="fs-4 text-gold"><i class="fa-solid fa-list"></i></span>
                            <span class="badge bg-light text-dark font-sans tracking-wide text-uppercase" style="font-size: 0.65rem;">Tabla</span>
                        </div>
                        <h3 class="card-title h6 text-muted text-uppercase tracking-wider font-sans mb-1" style="font-size: 0.7rem; font-weight: 600;">Categorías</h3>
                        <div class="display-5 fw-bold font-sans mb-3 text-dark" style="font-size: 2.2rem; font-weight: 700;"><?= $categoriasCount ?></div>
                        <?= Html::a('Ver Categorías <i class="fa-solid fa-arrow-right ms-1"></i>', ['/categoria/index'], ['class' => 'btn btn-outline-dark btn-sm rounded-0 w-100 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
                    </div>
                </div>
            </div>

            <!-- Clientes Card -->
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 border shadow-sm rounded-0 bg-white dashboard-card">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <span class="fs-4 text-gold"><i class="fa-solid fa-user-group"></i></span>
                            <span class="badge bg-light text-dark font-sans tracking-wide text-uppercase" style="font-size: 0.65rem;">Tabla</span>
                        </div>
                        <h3 class="card-title h6 text-muted text-uppercase tracking-wider font-sans mb-1" style="font-size: 0.7rem; font-weight: 600;">Clientes</h3>
                        <div class="display-5 fw-bold font-sans mb-3 text-dark" style="font-size: 2.2rem; font-weight: 700;"><?= $clientesCount ?></div>
                        <?= Html::a('Ver Clientes <i class="fa-solid fa-arrow-right ms-1"></i>', ['/cliente/index'], ['class' => 'btn btn-outline-dark btn-sm rounded-0 w-100 text-uppercase tracking-wider font-semibold', 'style' => 'font-size: 0.75rem;']) ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Curated Collections / Recent Items from DB -->
        <div class="my-5">
            <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3">
                <div>
                    <h2 class="section-title display-6 mb-2" style="font-size: 1.8rem;">Vista Rápida de Inventario</h2>
                    <p class="text-muted small mb-0 font-sans">Últimos perfumes registrados en el sistema de base de datos.</p>
                </div>
                <div>
                    <?= Html::a('Ver Todo el Inventario &raquo;', ['/perfume/index'], ['class' => 'view-all-link text-uppercase tracking-wider font-semibold']) ?>
                </div>
            </div>

            <div class="row g-4">
                <?php foreach ($perfumes as $perfume): ?>
                    <?php 
                    $imagePath = null;
                    if ($perfume->foto) {
                        $fullUploadedPath = Yii::getAlias('@webroot/uploads/') . $perfume->foto;
                        if (file_exists($fullUploadedPath)) {
                            $imagePath = Yii::getAlias('@web/uploads/') . $perfume->foto;
                        }
                    }
                    if (!$imagePath) {
                        $imageName = strtolower(str_replace(' ', '_', $perfume->nombre_perfume)) . '.png';
                        $fullImagePath = Yii::getAlias('@webroot/images/') . $imageName;
                        if (file_exists($fullImagePath)) {
                            $imagePath = Yii::getAlias('@web/images/') . $imageName;
                        }
                    }
                    ?>
                    <div class="col-md-4">
                        <div class="perfume-card h-100 bg-white border p-3 shadow-sm">
                            <div class="card-img-wrapper overflow-hidden mb-3 d-flex align-items-center justify-content-center" style="background-color: #EBE9E4; height: 260px;">
                                <?php if ($imagePath): ?>
                                    <img src="<?= $imagePath ?>" alt="<?= Html::encode($perfume->nombre_perfume) ?>" class="img-fluid perfume-img w-100 h-100" style="object-fit: cover;">
                                <?php else: ?>
                                    <div class="text-muted d-flex flex-column align-items-center justify-content-center gap-2">
                                        <i class="fa-solid fa-image fs-1"></i>
                                        <span class="small font-sans uppercase tracking-wider" style="font-size: 0.65rem;">Sin Imagen</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-flex justify-content-between align-items-baseline mb-1">
                                <span class="perfume-tag text-uppercase text-muted tracking-wider small" style="font-size: 0.7rem;">
                                    <?= Html::encode($perfume->categoria ? $perfume->categoria->nombre_categoria : 'General') ?>
                                    /
                                    <?= Html::encode($perfume->genero) ?>
                                </span>
                                <span class="perfume-price font-semibold text-dark">€<?= number_format($perfume->precio, 2) ?></span>
                            </div>
                            <h3 class="perfume-name h4 mb-2 text-dark" style="font-size: 1.3rem;"><?= Html::encode($perfume->nombre_perfume) ?></h3>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                <span class="text-muted small font-sans">Marca: <strong><?= Html::encode($perfume->marca ? $perfume->marca->nombre_marca : 'Sin Marca') ?></strong></span>
                                <span class="badge <?= $perfume->stock > 10 ? 'bg-success text-white' : 'bg-warning text-dark' ?> font-sans" style="font-size: 0.7rem; border-radius: 0;">Stock: <?= $perfume->stock ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>
