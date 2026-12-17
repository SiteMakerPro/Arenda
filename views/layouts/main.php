<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\assets\AppAsset;
use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;

AppAsset::register($this);

$this->registerCsrfMetaTags();
$this->registerMetaTag(['charset' => Yii::$app->charset], 'charset');
$this->registerMetaTag(['name' => 'viewport', 'content' => 'width=device-width, initial-scale=1, shrink-to-fit=no']);
$this->registerLinkTag(['rel' => 'icon', 'type' => 'image/x-icon', 'href' => Yii::getAlias('@web/favicon.ico')]);

$items = [
	['label' => 'Каталог', 'url' => ['/site/index']],
	['label' => 'Маршруты', 'url' => ['/site/routes']],
	['label' => 'Как арендовать', 'url' => ['/site/how-to']],
	['label' => 'Контакты', 'url' => ['/site/contact']],
	[
		'label' => 'Забронировать',
		'url' => ['#'],
		'linkOptions' => ['class' => 'btn btn-premium btn-amber px-4 py-2'],
		'options' => ['class' => 'nav-item ml-lg-4'],
	],
];
// Ссылка на админ-панель — только для администратора
if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) {
	$items[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
}

if (Yii::$app->user->isGuest) {
	$items[] = ['label' => 'Регистрация', 'url' => ['/user/create']];
	$items[] = ['label' => 'Вход', 'url' => ['/site/login']];
} else {
	$items[] = [
		'label' => 'Выход (' . Html::encode(Yii::$app->user->identity->email) . ')',
		'url' => ['/site/logout'],
		'linkOptions' => ['data-method' => 'post'],
	];
}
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
		<?php
		Navbar::begin([
			'brandLabel' => '<i class="fa-solid fa-bicycle logo-dot"></i> EcoRide',
			'brandUrl' => Yii::$app->homeUrl,
			'options' => [
				'class' => 'navbar navbar-expand-lg py-3',
			],
			'containerOptions' => ['class' => 'container'],
		]);

		echo Nav::widget([
			'options' => ['class' => 'navbar-nav ml-auto align-items-center'],
			'items' => $items,
		]);

		NavBar::end();
		?>
	</header>

	<main id="main" class="flex-grow-1" role="main">
		<?php foreach (Yii::$app->session->getAllFlashes() as $type => $messages): ?>
			<?php foreach ($messages as $message): ?>
				<div class="alert alert-<?= $type === 'error' ? 'danger' : 'success' ?>">
					<?= Html::encode($message) ?>
				</div>
			<?php endforeach; ?>
		<?php endforeach; ?>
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