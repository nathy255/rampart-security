@extends('layouts.app')

@section('content')
<!-- Hero Banner -->
<div class="hero-banner text-white text-center d-flex align-items-center justify-content-center"
     style="background-image: url('{{ asset('images/banner.png') }}'); height: 400px; background-size: cover; background-position: center;">
  <div class="container">
    <h1 class="display-4 fw-bold">Rampart Security Services Limited</h1>
    <p class="lead">Professional Security Solutions Across Tanzania</p>
    <a href="{{ route('contact') }}" class="btn btn-warning btn-lg mt-3">Get in Touch</a>
  </div>
</div>

<!-- Why Choose Us -->
<div class="container py-5">
  <h2 class="text-center mb-4">Why Choose Rampart?</h2>
  <div class="row text-center">
    <div class="col-md-4">
      <i class="bi bi-shield-lock fs-1 text-warning"></i>
      <h5 class="mt-3">Trusted Experience</h5>
      <p>Over a decade of proven security operations across sectors.</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-person-check fs-1 text-warning"></i>
      <h5 class="mt-3">Trained Personnel</h5>
      <p>Our guards are vetted, certified, and continuously trained.</p>
    </div>
    <div class="col-md-4">
      <i class="bi bi-headset fs-1 text-warning"></i>
      <h5 class="mt-3">24/7 Support</h5>
      <p>We’re always available — responsive, reliable, and alert.</p>
    </div>
  </div>
</div>

<!-- Services Overview -->
<div class="bg-light py-5">
  <div class="container">
    <h2 class="text-center mb-4">Our Services</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Guard Patrol</h5>
            <p class="card-text">Mobile and static patrol units for residential, commercial, and industrial zones.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Access Control</h5>
            <p class="card-text">Secure entry systems, ID verification, and perimeter management.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
          <div class="card-body">
            <h5 class="card-title">Event Security</h5>
            <p class="card-text">Crowd control, VIP escort, and emergency response for public and private events.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-4">
      <a href="{{ route('services.index') }}" class="btn btn-outline-dark">View All Services</a>
    </div>
  </div>
</div>

<!-- CTA -->
<div class="bg-dark text-white text-center py-5">
  <div class="container">
    <h2 class="mb-3">Ready to Secure Your Property?</h2>
    <p class="lead">Let Rampart Security design a solution tailored to your needs.</p>
    <a href="/contact" class="btn btn-warning btn-lg">Request a Quote</a>
  </div>
</div>
@endsection