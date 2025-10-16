<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}">
      <img src="{{ asset('images/rampart-logo.png') }}" alt="Rampart Logo" height="40" class="me-2">
      <span>Rampart Security Services Limited</span>
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">Home</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('about') ? 'active' : '' }}" href="/about">About</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('services') ? 'active' : '' }}" href="{{ route('services.index') }}">Services</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('clients') ? 'active' : '' }}" href="/clients">Clients</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('careers') ? 'active' : '' }}" href="/careers">Careers</a></li>
        <li class="nav-item"><a class="nav-link {{ request()->is('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>