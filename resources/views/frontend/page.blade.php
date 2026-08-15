<x-front-layout>

    @section('title', $menu->meta->meta_title ?? $page->name . ' — ' . $template->site_title)
    @section('meta_description', $menu->meta->meta_description ?? $template->meta_description)
    @section('meta_keywords', $menu->meta->meta_keywords ?? $template->meta_keywords)


<section class="portal-hero">
  <div class="hero-orb"></div>
  <div class="container hero-content">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
        <li class="breadcrumb-item"><a href="{{  route('home') }}" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
        <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px">{{  $page->name }}</li>
      </ol>
    </nav>
   <h1 class="hero-title fade-up">{{  $page->name }}</h1>
 </div>
</section>




<section class="py-5">
  <div class="container">
    <div class="text-center mb-5 fade-up">
      <span class="section-tag"><i class="bi bi-patch-check-fill"></i> {{  $page->name }}</span>
      <h2 class="section-title">{{  $page->heading }}</h2>

    </div>
    {!! $page->text !!}
  </div>
</section>
</x-front-layout>

