<nav class="portal-nav">
    <div class="container">
        <div class="nav-inner">
            <a class="nav-brand" href="{{ route('home') }}"><img src="{{ asset($template?->logo) }}"
                    alt="{{ $template?->site_name }}" /></a>
            <button class="nav-toggle" aria-label="Toggle menu"><i class="bi bi-list"></i></button>
            <ul class="nav-links">
                <li><a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a></li>

                @foreach ($menus as $menu)
                    @php
                        $isActive = false;

                        if ($menu->type === 'route') {
                            $isActive = request()->routeIs($menu->url);
                        } else {
                            $isActive = request()->is($menu->url);
                        }
                    @endphp

                    <li>
                        <a href="{{ $menu->type === 0 ? '/page/'.$menu->url : url($menu->url) }}"
                            @class(['active' => $isActive])>
                            {{ $menu->title }}
                        </a>
                    </li>
                @endforeach

            </ul>

        </div>
    </div>
</nav>
