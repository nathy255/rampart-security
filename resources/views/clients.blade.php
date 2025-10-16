@extends('layouts.app')

@section('content')
<div class="container py-5">
  <h2 class="text-center mb-4">Our Trusted Clients</h2>
  <p class="text-center mb-5">
    Rampart Security proudly serves a wide range of clients across Tanzania — from corporate offices to government institutions and private estates.
  </p>

  @php
    $clients = [
      ['name' => 'Client A', 'image' => 'images/helios-towers.png'],
      ['name' => 'Client B', 'image' => 'images/mipa.jpg'],
      ['name' => 'Client C', 'image' => 'images/construct.png'],
      ['name' => 'Client D', 'image' => 'images/cosmos.png'],
      ['name' => 'Client E', 'image' => 'images/NETIS.jpg'],
      ['name' => 'Client F', 'image' => 'images/mycn.webp'],
      ['name' => 'Client G', 'image' => 'images/newl.jpg'],
      ['name' => 'Client H', 'image' => 'images/tba.webp'],
    ];
  @endphp

  <div class="row text-center">
    @foreach($clients as $client)
      <div class="col-md-3 mb-4">
        <div class="border rounded p-3 shadow-sm bg-light">
          <img src="{{ asset($client['image']) }}" alt="{{ $client['name'] }}" class="img-fluid rounded shadow mb-2">
          <p class="mb-0">{{ $client['name'] }}</p>
        </div>
      </div>
    @endforeach
  </div>

  <div class="container py-5">
    <h3 class="text-center mb-4">What Our Clients Say</h3>
    <div class="row">
      @foreach([
        ['quote' => 'Rampart Security has been a reliable partner for our logistics operations.', 'name' => 'Operations Manager, Dar Logistics'],
        ['quote' => 'Their guards are professional, punctual, and well-trained.', 'name' => 'Facilities Director, Mwanza Mall'],
        ['quote' => 'We trust Rampart with our high-profile events — they always deliver.', 'name' => 'Event Coordinator, Arusha Expo'],
      ] as $testimonial)
        <div class="col-md-4 mb-4">
          <div class="border rounded p-4 shadow-sm bg-light h-100">
            <p class="mb-3">“{{ $testimonial['quote'] }}”</p>
            <footer class="blockquote-footer">{{ $testimonial['name'] }}</footer>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-8">
        <blockquote class="blockquote text-center p-4 bg-light rounded shadow-sm">
          <p class="mb-3 fs-5 fst-italic">“Rampart Security has consistently delivered top-tier protection for our facilities.”</p>
          <footer class="blockquote-footer mt-2">Operations Manager, <cite title="Source Title">Dart Logistics</cite></footer>
        </blockquote>
      </div>
    </div>
  </div>
</div>
@endsection