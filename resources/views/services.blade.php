@extends('layouts.app')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4">Our Services</h2>
  <p class="text-center mb-5">Rampart Security offers a wide range of professional protection services tailored to your needs.</p>

<div class="row">
    @foreach([
      ['icon' => 'shield-lock', 'title' => 'Security Guard Services', 'desc' => 'Trained guards for patrol, access control, and on-site monitoring.'],
      ['icon' => 'camera-video', 'title' => 'CCTV Camera Systems', 'desc' => 'High-resolution surveillance with 24/7 monitoring and installation.'],
      ['icon' => 'lightning-charge', 'title' => 'Electric Fencing', 'desc' => 'Certified installation of perimeter protection systems.'],
      ['icon' => 'geo-alt', 'title' => 'GPS Tracking', 'desc' => 'Real-time tracking for vehicles, personnel, and assets.'],
      ['icon' => 'bell', 'title' => 'Alarm Systems', 'desc' => 'Custom alarm setups with intrusion and fire detection.'],
      ['icon' => 'people', 'title' => 'Event Security', 'desc' => 'Crowd control and VIP protection for concerts, festivals, and gatherings.'],
      ['icon' => 'person-badge', 'title' => 'Executive Protection', 'desc' => '24/7 personal security for high-value individuals.'],
      ['icon' => 'file-earmark-text', 'title' => 'Risk Assessment', 'desc' => 'Site audits and threat analysis to strengthen your security posture.'],
      ['icon' => 'chat-left-text', 'title' => 'Consulting Services', 'desc' => 'Expert guidance on security planning and system design.'],
      ['icon' => 'fire', 'title' => 'Fire Alarm Monitoring', 'desc' => '24/7 fire alert systems to protect lives and property.'],
      ['icon' => 'door-closed', 'title' => 'Intrusion Detection', 'desc' => 'Advanced sensors and alerts for unauthorized access.'],
      ['icon' => 'paw', 'title' => 'K9 Security Services', 'desc' => 'Trained guard dogs for high-visibility deterrence.'],
    ] as $service)
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body text-center">
          <i class="bi bi-{{ $service['icon'] }} fs-1 text-warning mb-3"></i>
          <h5 class="card-title">{{ $service['title'] }}</h5>
          <p class="card-text">{{ $service['desc'] }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection