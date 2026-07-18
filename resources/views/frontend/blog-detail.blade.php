<x-front-layout>
<section class="portal-hero">
  <div class="hero-orb"></div>
  <div class="container hero-content">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb" style="background:transparent;padding:0;margin-bottom:16px">
        <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Home</a></li>
        <li class="breadcrumb-item"><a href="blog.php" style="color:rgba(255,255,255,0.5);text-decoration:none;font-weight:500;font-size:13px">Blog</a></li>
        <li class="breadcrumb-item active" style="color:rgba(255,255,255,0.8);font-size:13px" id="breadcrumbCat">Article</li>
      </ol>
    </nav>
    <div class="hero-badge fade-up"><i class="bi bi-newspaper"></i> <span id="articleCategory">Health Article</span></div>
    <h1 class="hero-title fade-up" id="articleTitle">Article</h1>
  </div>
</section>

<section class="py-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="profile-main-card" id="articleContent"></div>
        <div class="profile-main-card mt-3">
          <h4><i class="bi bi-chat-dots me-2 text-primary-custom"></i>Leave a Comment</h4>
          <form><div class="mb-3"><input type="text" class="form-control" placeholder="Your Name *" /></div><div class="mb-3"><input type="email" class="form-control" placeholder="Your Email *" /></div><div class="mb-3"><textarea class="form-control" rows="4" placeholder="Your Comment..."></textarea></div><button type="submit" class="btn btn-primary-custom">Post Comment <i class="bi bi-send"></i></button></form>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="profile-main-card"><h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary-custom"></i>Recent Posts</h5><div id="recentPosts"></div></div>
        <div class="profile-main-card mt-3"><h5 class="fw-bold mb-3"><i class="bi bi-tags me-2 text-primary-custom"></i>Categories</h5><div id="blogCategories"></div></div>
      </div>
    </div>
  </div>
</section>

</x-front-layout>
