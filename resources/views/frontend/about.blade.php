<x-front-layout>

    @section('main')
    @section('title', $template->site_title)
    @section('meta_description', $template->site_title ?? '')
    @section('meta_keywords', $template->meta_keywords ?? '')


<section class="portal-hero">
  <div class="hero-orb"></div>
  <div class="container hero-content">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
        <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">About Us</li>
      </ol>
    </nav>
    <div class="hero-badge fade-up"><i class="bi bi-info-circle"></i> About Apollo Health Portal</div>
    <h1 class="hero-title fade-up">About Apollo Health Portal</h1>
    <p class="hero-subtitle fade-up">India's most trusted healthcare network since 1983</p>
  </div>
</section>




<section class="py-5">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <span class="section-tag"><i class="bi bi-patch-check-fill"></i> {{  $about->name }}</span>
      <h2 class="section-title">{{  $about->heading }}</h2>

    </div>
    {!! $about->text !!}
  </div>
</section>
</x-front-layout>

