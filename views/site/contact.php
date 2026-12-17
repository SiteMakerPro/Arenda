<?php
use yii\bootstrap4\Html;
$this->title = 'EcoRide - Контакты';
?>
<section class="py-5" style="padding-top: 150px !important; min-height: 100vh;">
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-5">
                <h1 class="mb-4" style="font-size: 4rem;">На связи</h1>
                <p class="text-muted mb-5" style="font-size: 1.1rem;">Есть вопросы? Напишите нам, и мы поможем подобрать идеальный маршрут или ответим на любые вопросы по аренде.</p>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-wrap mr-3" style="width: 50px; height: 50px; margin-bottom: 0; border-radius: 12px; background: var(--sky); display: flex; justify-content: center; align-items: center;"><i class="fa-solid fa-location-dot"></i></div>
                    <div>
                        <h5 class="mb-0">Адрес</h5>
                        <p class="text-muted mb-0">г. Москва, Парк Горького</p>
                    </div>
                </div>
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-wrap mr-3" style="width: 50px; height: 50px; margin-bottom: 0; border-radius: 12px; background: var(--sky); display: flex; justify-content: center; align-items: center;"><i class="fa-solid fa-phone"></i></div>
                    <div>
                        <h5 class="mb-0">Телефон</h5>
                        <p class="text-muted mb-0">+7 (999) 123-45-67</p>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="icon-wrap mr-3" style="width: 50px; height: 50px; margin-bottom: 0; border-radius: 12px; background: var(--sky); display: flex; justify-content: center; align-items: center;"><i class="fa-solid fa-envelope"></i></div>
                    <div>
                        <h5 class="mb-0">Email</h5>
                        <p class="text-muted mb-0">hello@ecoride.ru</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 offset-lg-1">
                <div class="bento-card">
                    <form action="#" method="post">
                        <div class="form-group">
                            <input type="text" class="form-control" placeholder="Ваше имя" required>
                        </div>
                        <div class="form-group">
                            <input type="email" class="form-control" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <textarea class="form-control" rows="4" placeholder="Сообщение" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-premium w-100 mt-3">Отправить сообщение</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>