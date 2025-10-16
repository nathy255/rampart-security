@php use Illuminate\Support\Str; @endphp
@extends('layouts.app')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4">About Us</h2>

  <div class="row mb-5">
    <div class="col-md-6">
      <p>Rampart Security Services is a leading provider of security services for businesses of all sizes. We offer a wide range of solutions including access control, video surveillance, intrusion detection, fire alarm monitoring, and security guard services.</p>
      <p>Every business is unique, so we customize our security plans to meet specific needs. With 24/7 monitoring and support, we ensure your property is protected around the clock.</p>
      <p>With over 12 years of experience, we’ve built a reputation for excellence, reliability, and customer satisfaction. Our dedicated support team is available anytime to answer questions and resolve concerns.</p>
    </div>
    <div class="col-md-6">
      <img src="{{ asset('images/rampart-team.jpg') }}" alt="Rampart Security Team" class="img-fluid rounded shadow">
    </div>
  </div>

  <div class="row mb-5">
    <div class="col-md-6">
      <h4>Our History</h4>
      <p>Rampart Security Services is a locally registered company under the laws of Tanzania (Companies Act 2002 [Cap-212], Reg. No. 76276). Our head office is located in Nyakato, Gedeli, Mwanza City Council. We provide domestic, commercial, tower, patrol, and industrial security solutions using modern equipment.</p>
    </div>
    <div class="col-md-6">
      <h4>Vision</h4>
      <p>To safeguard, protect, and offer maximum security to our clients and their properties.</p>

      <h4>Mission</h4>
      <p>We are committed to maintaining high standards and excellence in our services.</p>

      <h4>Main Objective</h4>
      <p>To deliver suitable and reliable security that meets client expectations. We also advise on technological advancements to ensure international standards are met.</p>
    </div>
  </div>
</div>

<div class="container py-5">
  <h3 class="text-center mb-4">Meet Our Leadership</h3>
  <div class="row text-center">
    @foreach($team as $member)
    <div class="col-md-4 mb-4">
      <div class="card h-100 shadow-sm">
      <img src="{{ Str::startsWith($member->photo, 'http') ? $member->photo : asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title">{{ $member->name }}</h5>
          <p class="card-text text-muted">{{ $member->role }}</p>
        </div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endsection