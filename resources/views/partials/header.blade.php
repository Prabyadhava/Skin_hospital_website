@php($nav = ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'contact' => 'Contact'])
<header class="site-header" data-header>
    <a class="brand" href="{{ route('home') }}">
        <span class="brand__mark" style="--mark: url('{{ asset('images/logo-mark.png') }}')"></span>
        <span class="brand__name">{{ config('clinic.name') }}</span>
    </a>

    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav" data-menu-toggle>
        <span class="menu-toggle__label">Menu</span>
        <span class="menu-toggle__bars" aria-hidden="true"></span>
    </button>

    <nav class="site-nav" id="site-nav" aria-label="Main" data-menu>
        <ul class="site-nav__links">
            @foreach ($nav as $route => $label)
                <li><a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a></li>
            @endforeach
        </ul>
        <div class="site-nav__actions">
            <a class="phone-link" href="{{ App\Support\Clinic::whatsappUrl() }}" target="_blank" rel="noopener" aria-label="WhatsApp {{ config('clinic.phone') }}">{{ config('clinic.phone') }}</a>
            <a class="button button--small" href="{{ App\Support\Clinic::bookingUrl() }}"><span>Book Appointment</span></a>
        </div>
    </nav>
</header>
