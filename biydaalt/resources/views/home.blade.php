<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Digital Divas</title>


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
body{
    background: #f5f7fb;
    margin: 0;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.navbar{
    background: mediumaquamarine;
    padding: 18px 0;
}


.carousel-control-prev-icon,
.carousel-control-next-icon {
    filter: invert(1);
    background-color: rgba(0,0,0,0.2);
    border-radius: 50%;
    padding: 10px;
}

.carousel-inner {
    background: #fff;
    padding: 80px 0;
}

.carousel-item h1 {
    font-size: 1.4rem !important;
    line-height: 1.2;
    margin-bottom: 10px;
}

.card {
    max-width: 250px;
    min-height: 200px;
    margin: 8px auto;
    padding-bottom: 8px;
}

.card-img-top {
    height: 150px !important;
    object-fit: contain;
}

.carousel-item .container {
    padding-top: 10px;
    padding-bottom: 10px;
}

.card-body {
    padding: 14px 16px 18px;
}

.card-body h4 {
    margin-bottom: 8px;
}

.card-body p {
    margin-bottom: 0;
}
.features {
    background: #f8f9fc;
    display: none;
}

.features.is-visible {
    display: block;
}

.feature-box {
    background: #fff;
    border-radius: 12px;
    transition: 0.3s;
}

.feature-box-primary {
    background: #73c7b6;
    color: #fff;
}

.feature-box-secondary {
    background: #f49aa0;
    color: #fff;
}

.feature-box-success {
    background: #4fd1a1;
    color: #fff;
}

.feature-box-info {
    background: #74cdea;
    color: #fff;
}

.feature-box-primary p,
.feature-box-secondary p,
.feature-box-success p,
.feature-box-info p {
    color: rgba(255, 255, 255, 0.9) !important;
}

.feature-box:hover {
    transform: translateY(-5px);
}

.icon {
    font-size: 24px;
}

.icon {
    font-size: 24px;
}

footer {
    margin-top: auto;
    background: #fff;
}


</style>

</head>

<body>

<nav class="navbar shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold">Digital Divas</a>
  </div>
</nav>

<section class="hero">

<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">

  <div class="carousel-inner">


    <div class="carousel-item active" data-show-features="true">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-md-6">
            <h1>jkhkk</h1>
            <p>Тайлбар</p>
          </div>
          <div class="col-md-6">
           
          </div>
        </div>
      </div>
    </div>


      
<div class="carousel-item">
  <div class="container">
    <div class="row justify-content-center g-4">

      <div class="col-md-4">
        <div class="card shadow">

          <img src="{{ asset('images/Enkhrii.jpeg') }}" alt="image" class="card-img-top">

          <div class="card-body text-center">
            <h4>Э.Энхриймаа</h4>
            <p>Багийн ахлагч</p>
          </div>

        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow">

          <img src="{{ asset('images/Anujin.jpg') }}" alt="image" class="card-img-top">

          <div class="card-body text-center">
            <h4>Э.Анужин</h4>
            <p>Багийн гүшүүн</p>
          </div>

        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow">

          <img src="{{ asset('images/Bolorjin.jpeg') }}" alt="image" class="card-img-top">

          <div class="card-body text-center">
            <h4>Ч.Болоржин</h4>
            <p>Багийн гүшүүн</p>
          </div>

        </div>
      </div>

    </div>
  </div>

</div>


  
  <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon"></span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon"></span>
  </button>

</div>

</section>
 <section id="featuresSection" class="features py-5">
  <div class="container text-center">

   

    <div class="row g-4">

      <div class="col-md-3">
        <div class="feature-box feature-box-primary shadow-sm p-4">
          <div class="icon mb-3">⚡</div>
          <h5>Quick and Simple</h5>
          <p class="text-muted small">List your project's benefit</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="feature-box feature-box-secondary shadow-sm p-4">
          <div class="icon mb-3">⚡</div>
          <h5>Lightning Fast</h5>
          <p class="text-muted small">List your project's benefit</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="feature-box feature-box-success shadow-sm p-4">
          <div class="icon mb-3">🔧</div>
          <h5>Extendable</h5>
          <p class="text-muted small">List your project's benefit</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="feature-box feature-box-info shadow-sm p-4">
          <div class="icon mb-3">📄</div>
          <h5>Fully Documented</h5>
          <p class="text-muted small">List your project's benefit</p>
        </div>
      </div>

    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('myCarousel');
    const featuresSection = document.getElementById('featuresSection');

    if (!carousel || !featuresSection) {
        return;
    }

    function updateFeaturesVisibility() {
        const activeItem = carousel.querySelector('.carousel-item.active');
        const shouldShow = activeItem && activeItem.dataset.showFeatures === 'true';
        featuresSection.classList.toggle('is-visible', shouldShow);
    }

    updateFeaturesVisibility();
    carousel.addEventListener('slid.bs.carousel', updateFeaturesVisibility);
});
</script>


<footer class="text-center p-3 bg-white text-black">
  &copy; Made by Digital Divas - 2026
</footer>

</body>
</html>
