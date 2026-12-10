<?php
use yii\helpers\Url;
$this->title = 'EcoRide - Премиальная аренда электровелосипедов';
?>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="hero-title">Почувствуй<br>свободу.</h1>
                <p class="hero-text">Исследуй эко-тропы, покоряй вершины и заботься о планете. Твой драйв начинается здесь, на электроприводе.</p>
                <a href="<?= Url::to(['/site/routes']) ?>" class="btn btn-premium">Выбрать маршрут <i class="fa-solid fa-arrow-right ml-2"></i></a>
            </div>
            <div class="col-lg-6">
                <div class="hero-image-wrapper">
                    <img src="<?= Url::to('@web/images/photo-1541625602330-2277a4c46182.webp') ?>" alt="Электровелосипед на природе">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 mt-5">
    <div class="container py-5">
        <h2 class="mb-5" style="font-size: 3rem;">Почему выбирают нас</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="bento-card">
                    <div class="icon-wrap"><i class="fa-solid fa-bolt"></i></div>
                    <h3>Мощность</h3>
                    <p>Современные моторы помогают преодолеть любые подъемы без лишних усилий.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="bento-card">
                    <div class="icon-wrap"><i class="fa-solid fa-leaf"></i></div>
                    <h3>Экология</h3>
                    <p>Ноль выбросов CO2. Мы заботимся о природе, чтобы вы могли ей наслаждаться.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="bento-card">
                    <div class="icon-wrap"><i class="fa-solid fa-shield-halved"></i></div>
                    <h3>Безопасность</h3>
                    <p>Шлемы, замки и регулярный техосмотр каждого велосипеда в комплекте.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" style="background: var(--sky);">
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-end mb-5">
            <h2 style="font-size: 3rem; margin: 0;">Топовые маршруты</h2>
            <a href="<?= Url::to(['/site/routes']) ?>" class="btn btn-premium d-none d-md-block">Все маршруты</a>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="<?= Url::to(['/site/routes']) ?>" class="route-card">
                    <img src="<?= Url::to('@web/images/photo-1517649763962-0c623066013b.webp') ?>" alt="Речная тропа">
                    <div class="route-overlay">
                        <h3>Речные просторы</h3>
                        <p>15 КМ • Легкий</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="<?= Url::to(['/site/routes']) ?>" class="route-card">
                    <img src="<?= Url::to('@web/images/photo-1502744688674-c619d1586c9e.webp') ?>" alt="Лесная тропа">
                    <div class="route-overlay">
                        <h3>Лесное кольцо</h3>
                        <p>25 КМ • Средний</p>
                    </div>
                </a>
            </div>
            <div class="col-lg-4 col-md-6 mb-4">
                <a href="<?= Url::to(['/site/routes']) ?>" class="route-card">
                    <img src="<?= Url::to('@web/images/photo-1541625602330-2277a4c46182 (1).webp') ?>" alt="Горная тропа">
                    <div class="route-overlay">
                        <h3>Горный серпантин</h3>
                        <p>40 КМ • Экстрим</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>