<nav class="portal-nav">
    <div class="container">
        <div class="nav-inner">

            <a class="nav-brand" href="{{ route('home') }}">
                <img src="{{ asset($template?->logo) }}"
                     alt="{{ $template?->site_name }}" />
            </a>

            <button class="nav-toggle" aria-label="Toggle menu">
                <i class="bi bi-list"></i>
            </button>

            <ul class="nav-links">
                <li>
                    <a href="{{ route('home') }}"
                       @class(['active' => request()->routeIs('home')])>
                        Home
                    </a>
                </li>

                @foreach ($menus as $menu)
                    @php
                        $isActive = $menu->type === 'route'
                            ? request()->routeIs($menu->url)
                            : request()->is($menu->url);
                    @endphp

                    <li>
                        <a href="{{ $menu->type === 0
                            ? '/page/' . $menu->url
                            : url($menu->url) }}"
                           @class(['active' => $isActive])>
                            {{ $menu->title }}
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="language-controls">
                <div id="google_translate_element"></div>

                <div class="lang-wrap notranslate" id="langWrap">
                    <button
                        type="button"
                        class="lang-btn notranslate"
                        id="langBtn"
                        onclick="toggleLang(event)"
                        translate="no">

                        <i class="bi bi-globe-americas"></i>
                        <span id="langLabel" translate="no">English</span>
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>

                    <div class="lang-menu notranslate"
                         id="langMenu"
                         translate="no">

                        <div class="p-2 border-bottom">
                            <input
                                class="form-control form-control-sm"
                                id="langSearch"
                                type="text"
                                placeholder="Search..."
                                oninput="filterLangs(this.value)"
                                onclick="event.stopPropagation()">
                        </div>

                        <div class="lang-list" id="langList"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>
