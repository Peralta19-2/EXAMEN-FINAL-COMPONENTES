<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

?>
<footer id="footer" class="mt-auto py-5 bg-white border-top">
    <div class="container">
        <div class="row align-items-center justify-content-between g-4">
            <div class="col-md-5 text-center text-md-start">
                <span class="footer-brand font-serif text-uppercase tracking-widest d-block mb-2" style="font-size: 1.2rem; font-weight: 500;">L'ESSENCE</span>
                <span class="text-muted small tracking-wide">&copy; <?= date('Y') ?> L'ESSENCE PERFUMES. ALL RIGHTS RESERVED.</span>
            </div>
            <div class="col-md-7">
                <div class="d-flex flex-column flex-md-row align-items-center justify-content-md-end gap-3 gap-md-4">
                    <div class="footer-links d-flex flex-wrap justify-content-center gap-3 gap-md-4 small tracking-wider text-uppercase">
                        <?= Html::a('Privacy Policy', ['/site/index'], ['class' => 'text-muted text-decoration-none hover-dark']) ?>
                        <?= Html::a('Terms of Service', ['/site/index'], ['class' => 'text-muted text-decoration-none hover-dark']) ?>
                        <?= Html::a('Shipping & Returns', ['/site/index'], ['class' => 'text-muted text-decoration-none hover-dark']) ?>
                        <?= Html::a('Contact', ['/site/contact'], ['class' => 'text-muted text-decoration-none hover-dark']) ?>
                    </div>
                    <div class="footer-icons d-flex gap-3 fs-6 ms-md-2 text-muted">
                        <i class="fa-solid fa-share-nodes cursor-pointer hover-dark"></i>
                        <i class="fa-solid fa-globe cursor-pointer hover-dark"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
