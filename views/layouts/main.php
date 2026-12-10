<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap4\Html;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>" class="h-100">
<head>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="d-flex flex-column h-100">
<?php $this->beginBody() ?>

<header id="header">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            <a class="navbar-brand" href="<?= Yii::$app->homeUrl ?>">
                <i class="fa-solid fa-bicycle logo-dot"></i> EcoRide
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item"><?= Html::a('Каталог', ['/site/index'], ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('Маршруты', ['/site/routes'], ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('Как арендовать', ['/site/how-to'], ['class' => 'nav-link']) ?></li>
                    <li class="nav-item"><?= Html::a('Контакты', ['/site/contact'], ['class' => 'nav-link']) ?></li>
                    <li class="nav-item ml-lg-4">
                        <?= Html::a('Забронировать', ['#'], ['class' => 'btn btn-premium btn-amber px-4 py-2']) ?>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main id="main" class="flex-grow-1" role="main">
    <?= $content ?>
</main>

<footer class="footer">
    <div class="container text-center">
        <p class="mb-0">&copy; <?= date('Y') ?> EcoRide. Премиальная аренда электровелосипедов. Сделано с заботой о планете.</p>
    </div>
</footer>

<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>