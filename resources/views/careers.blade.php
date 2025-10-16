@extends('layouts.app')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4">Join Our Team</h2>
  <p class="text-center mb-5">Rampart Security is always looking for dedicated, professional individuals to join our growing team. If you’re passionate about safety and service, we’d love to hear from you.</p>

  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Security Guard</h5>
          <p class="card-text">We’re hiring experienced guards for residential and commercial assignments. Must be physically fit, disciplined, and have basic training.</p>
          <a href="/contact" class="btn btn-outline-dark">Apply Now</a>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title">Control Room Operator</h5>
          <p class="card-text">Seeking tech-savvy personnel to monitor CCTV feeds and coordinate field teams. Prior experience preferred.</p>
          <a href="/contact" class="btn btn-outline-dark">Apply Now</a>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-5">
    <p class="lead">Don’t see a role that fits? Send us your CV and we’ll keep you in mind for future openings.</p>
    <a href="/contact" class="btn btn-warning btn-lg">Submit Your CV</a>
  </div>
</div>
@endsection