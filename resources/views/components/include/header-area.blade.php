<nav class="portal-nav">
  <div class="container">
    <div class="nav-inner">
      <a class="nav-brand" href="{{ route('home') }}"><img src="{{asset($template->logo)}}" alt="{{$template->site_name}}" /></a>
      <button class="nav-toggle" aria-label="Toggle menu"><i class="bi bi-list"></i></button>
      <ul class="nav-links">
        <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>
        <li><a href="{{ url('page/about-us') }}" @class(['active' => request()->is('page/about-us')])>About Us</a></li>
        <li><a href="{{ route('front.doctors.index') }}" @class(['active' => request()->routeIs('front.doctors.*')])>Doctors</a></li>
        <li><a href="{{ route('front.hospitals.index') }}" @class(['active' => request()->routeIs('front.hospitals.*')])>Hospitals</a></li>
        <li><a href="{{ route('front.specialties') }}" @class(['active' => request()->routeIs('front.specialties')])>Specialties</a></li>
        <li><a href="{{ route('blogs.index') }}" @class(['active' => request()->routeIs('blogs.*')])>Blog</a></li>
        <li><a href="{{ route('front.contact') }}" @class(['active' => request()->routeIs('front.contact')])>Contact</a></li>
      </ul>

    </div>
  </div>
</nav>

