@extends('layouts.app')

@section('content')
<section class="hero-section">
    <div class="container hero-container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="hero-badge">Fast. Free. Made for everyone.</span>
                <h1>Everyday tools,<br><span>made beautifully simple.</span></h1>
                <p class="hero-copy">Convert, calculate, format and create with a growing collection of thoughtfully designed online tools. No clutter, no complicated setup.</p>
                <div class="hero-actions">
                    <a class="btn btn-primary btn-lg" href="{{ route('tools.index') }}">Explore tools</a>
                    <a class="btn btn-outline-primary btn-lg" href="#about">Learn more</a>
                </div>
                <div class="hero-trust">
                    <span><strong>100%</strong> browser friendly</span>
                    <span><strong>Fast</strong> and responsive</span>
                    <span><strong>Free</strong> to get started</span>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-visual">
                    <div class="visual-orbit orbit-one"></div>
                    <div class="visual-orbit orbit-two"></div>
                    <div class="hero-logo-card"><img src="{{ asset('images/orbital-e-gear-logo-cropped.png') }}" alt="Orbital E Gear"></div>
                    <div class="floating-chip chip-one">Clean UI</div>
                    <div class="floating-chip chip-two">Quick results</div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="tools-section section-space" id="tools">
    <div class="container">
        <div class="section-intro text-center">
            <span class="section-kicker">Popular tools</span>
            <h2>Useful tools for work and everyday life</h2>
            <p>Everything you need, designed to be quick, accurate and pleasantly simple.</p>
        </div>
        <div class="row g-4 tool-grid">
            @forelse($tools as $tool)
                <div class="col-md-6 col-lg-4">
                    <a class="tool-card" href="{{ $tool->external_url ?: route('tools.show', $tool) }}" @if($tool->external_url) target="_blank" rel="noopener" @endif>
                        <span class="tool-icon">{{ $tool->icon ?: 'TL' }}</span>
                        <span><strong>{{ $tool->name }}</strong><small>{{ $tool->short_description }}</small></span>
                        <span class="tool-open">Open</span>
                    </a>
                </div>
            @empty
                <div class="col-12"><div class="text-center text-muted py-5">Tools are being prepared. Please check back soon.</div></div>
            @endforelse
        </div>
    </div>
</section>

<section class="about-section section-space" id="about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <div class="about-visual">
                    <span class="about-ring"></span>
                    <img src="{{ asset('images/orbital-e-gear-logo-cropped.png') }}" alt="{{ $websiteSetting?->website_name ?: config('app.name') }}">
                    <div class="about-stat"><strong>Simple by design</strong><span>Powerful underneath</span></div>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="section-kicker">About us</span>
                <h2>Tools should save time, not create more work.</h2>
                <p>We build focused digital utilities that remove unnecessary steps. Every tool is designed around clarity, speed and a smooth experience on every screen.</p>
                <div class="feature-list">
                    <div><span>01</span><strong>Focused experience</strong><p>Clear interfaces with exactly what you need.</p></div>
                    <div><span>02</span><strong>Responsive everywhere</strong><p>Made for desktop, tablet and mobile.</p></div>
                    <div><span>03</span><strong>Built to grow</strong><p>A flexible collection that keeps getting better.</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="why-section section-space">
    <div class="container">
        <div class="why-panel">
            <div><span class="section-kicker">Why choose us</span><h2>Less friction. More getting things done.</h2></div>
            <div class="why-points"><span>Quick results</span><span>Thoughtful design</span><span>Secure workflow</span><span>Always improving</span></div>
        </div>
    </div>
</section>

<section class="cta-section">
    <div class="container">
        <div class="cta-panel">
            <div><span class="section-kicker">Ready when you are</span><h2>Find the right tool and get it done.</h2><p>Simple utilities, polished experience, zero unnecessary complexity.</p></div>
            <a class="btn btn-light btn-lg" href="{{ route('tools.index') }}">Browse all tools</a>
        </div>
    </div>
</section>
@endsection
