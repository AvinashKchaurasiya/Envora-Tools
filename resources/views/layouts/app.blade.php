<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('title', $websiteSetting?->default_meta_title ?: $websiteSetting?->website_name ?: config('app.name'))
    </title>
    <meta name="description" content="@yield('meta_description', $websiteSetting?->default_meta_description)">
    <meta name="keywords" content="@yield('meta_keywords', $websiteSetting?->meta_keywords)">
    <meta name="robots"
        content="@yield('robots', ($websiteSetting?->allow_search_indexing ?? true) ? 'index,follow' : 'noindex,nofollow')">
    <meta property="og:title" content="@yield('title', $websiteSetting?->default_meta_title ?: $websiteSetting?->website_name)">
    <meta property="og:description" content="@yield('meta_description', $websiteSetting?->default_meta_description)">
    @hasSection('og_image')<meta property="og:image" content="@yield('og_image')">@elseif($websiteSetting?->og_image)<meta property="og:image" content="{{ asset('storage/'.$websiteSetting->og_image) }}">@endif
    <link rel="canonical" href="@yield('canonical', $websiteSetting?->canonical_url ?: url()->current())">
    @if($websiteSetting?->favicon)
    <link rel="icon" href="{{ asset('storage/' . $websiteSetting->favicon) }}">@endif
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.2.0/mdb.min.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/css/theme.css', 'resources/css/homepage.css', 'resources/css/tools.css', 'resources/js/app.js'])
</head>

<body class="site-body">
    <nav class="navbar navbar-expand-lg border-bottom">
        <div class="container position-relative">
            <a class="navbar-brand d-flex align-items-center"
                href="{{ route('home') }}">@if($websiteSetting?->header_logo)<img class="site-logo"
                    src="{{ asset('storage/' . $websiteSetting->header_logo) }}"
                alt="{{ $websiteSetting->website_name }}">@else<img class="site-logo default-logo"
                        src="{{ asset('images/orbital-e-gear-logo-cropped.png') }}"
                    alt="Orbital E Gear">@endif
            </a>
            <button class="navbar-toggler" type="button" data-mdb-collapse-init data-mdb-target="#mainNavigation"
                aria-controls="mainNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">About</a></li>
                    <li class="nav-item tools-dropdown">
                        <details data-tools-menu>
                            <summary class="nav-link" id="toolsDropdown">Tools</summary>
                            <div class="tools-menu-panel" aria-labelledby="toolsDropdown">
                                <a class="tools-menu-all" href="{{ route('tools.index') }}">All Tools <span aria-hidden="true">&rarr;</span></a>
                                @foreach ($toolMenuCategories as $menuCategory)
                                    <section class="tools-menu-category">
                                        <h2 class="tools-menu-heading">
                                            <a href="{{ route('tool-categories.show', $menuCategory) }}">{{ $menuCategory->name }}</a>
                                        </h2>
                                        <ul class="tools-menu-grid">
                                            @foreach ($menuCategory->tools as $menuTool)
                                                <li>
                                                    <a class="tools-menu-link" href="{{ route('tools.show', $menuTool) }}">
                                                        <span class="tools-menu-icon" aria-hidden="true">{{ $menuTool->icon ?: 'TL' }}</span>
                                                        <span>{{ $menuTool->name }}</span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </section>
                                @endforeach
                            </div>
                        </details>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <main>@yield('content')</main>
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer-grid">
                <div class="site-footer-brand">
                    <a href="{{ route('home') }}">
                        @if ($websiteSetting?->footer_logo)
                            <img class="footer-logo" src="{{ asset('storage/' . $websiteSetting->footer_logo) }}"
                                alt="{{ $websiteSetting->website_name ?: config('app.name') }}">
                        @else
                            <img class="footer-logo default-logo" src="{{ asset('images/orbital-e-gear-logo-cropped.png') }}"
                                alt="Orbital E Gear">
                        @endif
                    </a>
                    @if ($websiteSetting?->footer_text || $websiteSetting?->tagline)
                        <p>{{ $websiteSetting->footer_text ?: $websiteSetting->tagline }}</p>
                    @endif
                </div>
                <nav class="site-footer-group" aria-labelledby="footer-resources">
                    <h2 id="footer-resources">Resources</h2>
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        @foreach ($toolMenuCategories->flatMap->tools->take(4) as $footerTool)
                            <li><a href="{{ route('tools.show', $footerTool) }}">{{ $footerTool->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                <nav class="site-footer-group" aria-labelledby="footer-tools">
                    <h2 id="footer-tools">Tools</h2>
                    <ul>
                        <li><a href="{{ route('tools.index') }}">All Tools</a></li>
                        @foreach ($toolMenuCategories as $footerCategory)
                            <li><a href="{{ route('tool-categories.show', $footerCategory) }}">{{ $footerCategory->name }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                <nav class="site-footer-group" aria-labelledby="footer-about">
                    <h2 id="footer-about">About</h2>
                    <ul>
                        <li><a href="{{ route('home') }}#about">About Us</a></li>
                        @if ($websiteSetting?->contact_email)
                            <li><a href="mailto:{{ $websiteSetting->contact_email }}">{{ $websiteSetting->contact_email }}</a></li>
                        @endif
                        @if ($websiteSetting?->contact_phone)
                            <li>{{ $websiteSetting->contact_phone }}</li>
                        @endif
                        @if ($websiteSetting?->address)
                            <li>{{ $websiteSetting->address }}</li>
                        @endif
                    </ul>
                </nav>
            </div>
            <div class="site-footer-bottom">
                <small>&copy; {{ now()->year }} {{ $websiteSetting?->website_name ?: config('app.name') }}. All rights reserved.</small>
            </div>
        </div>
    </footer>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/8.2.0/mdb.umd.min.js">
    </script>
</body>

</html>
