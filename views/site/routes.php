<?php
use yii\helpers\Url;
$this->title = 'EcoRide - Маршруты';
?>
<section class="py-5" style="padding-top: 150px !important;">
    <div class="container">
        <h1 class="mb-5" style="font-size: 4rem;">Выбери свою тропу</h1>
        <div class="row">
            <div class="col-lg-6 mb-4">
                <div class="route-card" style="height: 500px;">
                    <img src="<?= Url::to('@web/images/photo-1517649763962-0c623066013b.avif') ?>" alt="Речная тропа">
                    <div class="route-overlay">
                        <h3>Речные просторы</h3>
                        <p>15 КМ • Легкий</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="route-card" style="height: 500px;">
                    <img src="<?= Url::to('@web/images/photo-1502744688674-c619d1586c9e.avif') ?>" alt="Лесная тропа">
                    <div class="route-overlay">
                        <h3>Лесное кольцо</h3>
                        <p>25 КМ • Средний</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-4">
                <div class="route-card" style="height: 400px;">
                    <img src="<?= Url::to('@web/images/photo-1541625602330-2277a4c46182.avif') ?>" alt="Горная тропа">
                    <div class="route-overlay">
                        <h3>Горный серпантин</h3>
                        <p>40 КМ • Экстрим</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>