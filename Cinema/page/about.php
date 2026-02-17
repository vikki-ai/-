<?php
require_once '../config/init.php';
$title = 'О нас';
$pageCss = '/sccabout';
include '../partials/header.php';
?>

<body class="about__body">
    <div class="container">
        <div class="about__content">
            <div class="about__main">
                <div class="about__logo">
                    <p class="about__logo-text"><span class="about__logo-NE">Ne</span>NetFlix</p>
                </div>

                <div class="about__slogan">
                    <p class="about__slogan-text">
                        Онлайн-касса, где каждый билет — это шаг в мир эмоций,<br>
                        приключений и незабываемых историй на большом экране.
                    </p>
                </div>
            </div>
        </div>

        <div class="about__line-block">
            <div class="about__line"></div>
        </div>

        <div class="about__newseans">
            <p class="about__newseans-txt">
                Новые сеансы
            </p>
        </div>

        <div class="about__description">
            <div class="about__info">
                <p class="about__info-text">
                    Добро пожаловать в NeNetFlix — ваш персональный кинотеатр в кармане! 
                </p>
                
                <ul class="about__features">
                    <li class="about__feature">• Обширная коллекция фильмов и сериалов</li>
                    <li class="about__feature">• Высокое качество видео в HD</li>
                    <li class="about__feature">• Удобный поиск и рекомендации</li>
                    <li class="about__feature">• Просмотр на любом устройстве</li>
                    <li class="about__feature">• Персональные подборки</li>
                </ul>
            </div>
            
            <div class="about__team">
                <h2 class="about__team-title">Наша команда</h2>
                <p class="about__team-text">
                    Мы — команда профессионалов, объединенных любовью к кино. Каждый день мы работаем над тем, чтобы сделать ваш просмотр максимально комфортным и приятным.
                </p>
            </div>
            
            <div class="about__history">
                <h2 class="about__history-title">История компании</h2>
                <p class="about__history-text">
                    NeNetFlix был основан в 2023 году группой энтузиастов, влюбленных в киноиндустрию. Наша миссия — сделать качественное кино доступным каждому.
                </p>
            </div>
            
            <div class="about__values">
                <h2 class="about__values-title">Наши ценности</h2>
                <ul class="about__values-list">
                    <li class="about__value">• Качество контента</li>
                    <li class="about__value">• Удобство использования</li>
                    <li class="about__value">• Клиентоориентированность</li>
                    <li class="about__value">• Инновации</li>
                </ul>
            </div>
        </div>
    </div>
</body>
<?php include 'footer.php'; ?>