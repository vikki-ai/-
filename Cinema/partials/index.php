<?php include 'header.php'; ?>
<div class="hero-container">
<section class="hero">
    <h1>Добро пожаловать в наш особый город фильмов</h1>
    <div class="special-movies">
        <h2>НАШИ ЛУЧШИЕ ФИЛЬМЫ</h2>
        <p class="mini-text">Добро пожаловать в царство кино — место, где мечты становятся реальностью, а реальность превращается в искусство.
          Погрузитесь в мир кинематографа — здесь каждый кадр рассказывает уникальную историю, а каждый фильм открывает новые грани реальности.</p>
        <a href="../page/about.php" class="read-more">Узнать больше</a>
    </div>
</section>
</div>

<hr>

  <h3 class="recomend">Рекомендуем</h3>
<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <div class="row g-0">
        <div class="col-4">
          <img src="/media/images/eva.jpg" class="d-block img-fluid" alt="Изображение 1">
        </div>
        <div class="col-4">
          <img src="/media/images/osd.webp" class="d-block img-fluid" alt="Изображение 2">
        </div>
        <div class="col-4">
          <img src="/media/images/stellar.jfif" class="d-block img-fluid" alt="Изображение 3">
        </div>
        <div class="col-4">
          <img src="/media/images/fnaf.webp" class="d-block img-fluid" alt="Изображение 4">
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <div class="row g-0">

        <div class="col-4">
          <img src="/media/images/homealone.jfif" class="d-block img-fluid" alt="Изображение 5">
        </div>
        <div class="col-4">
          <img src="/media/images/vlastelin.jfif" class="d-block img-fluid" alt="Изображение 6">
        </div>
        <div class="col-4">
          <img src="/media/images/ostrov.jfif" class="d-block img-fluid" alt="Изображение 6">
        </div>
        <div class="col-4">
          <img src="/media/images/valli.jfif" class="d-block img-fluid" alt="Изображение 6">
        </div>
      </div>
    </div>
  </div>
  
  <!-- Кнопки навигации -->
  <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Предыдущий</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Следующий</span>
  </button>
</div>

<!-- Подключение JavaScript Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


<?php include 'footer.php'; ?>