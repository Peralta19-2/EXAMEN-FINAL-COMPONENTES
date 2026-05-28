<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var string $content */

use app\widgets\Alert;
use yii\bootstrap5\Breadcrumbs;
use yii\helpers\Html;

$this->render('_head');
$isLogin = Yii::$app->controller->route === 'site/login';

$this->registerJs("
    function setupResponsiveTables() {
        document.querySelectorAll('.table-custom').forEach(function(table) {
            let headers = Array.from(table.querySelectorAll('thead th')).map(th => th.innerText.trim());
            table.querySelectorAll('tbody tr').forEach(function(row) {
                row.querySelectorAll('td').forEach(function(td, index) {
                    if (headers[index] && headers[index] !== 'ACCIONES' && headers[index] !== 'ACCION' && headers[index] !== '') {
                        td.setAttribute('data-label', headers[index]);
                    }
                });
            });
        });
    }
    setupResponsiveTables();
    
    // Support dynamic updates
    $(document).on('pjax:complete', setupResponsiveTables);
");
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100" data-bs-theme="light">
<head>
    <?php $this->head() ?>
    <title><?= Html::encode($this->title) ?></title>
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<?php if (!$isLogin): ?>
    <?= $this->render('_header') ?>
<?php endif ?>

<main id="main" class="flex-grow-1" role="main">
    <?php if (Yii::$app->controller->route === 'site/index' || $isLogin): ?>
        <?= Alert::widget() ?>
        <?= $content ?>
    <?php else: ?>
        <div class="container">
            <?php if (!empty($this->params['breadcrumbs'])): ?>
                <?= Breadcrumbs::widget(['links' => $this->params['breadcrumbs']]) ?>
            <?php endif ?>
            <?= Alert::widget() ?>
            <?= $content ?>
        </div>
    <?php endif ?>
</main>

<?php if (!$isLogin): ?>
    <?= $this->render('_footer') ?>
<?php endif ?>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
