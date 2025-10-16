@extends('layouts.app')

@section('content')
<div class="container">
  <h2>{{ $service->title }}</h2>
  <p>{{ $service->description }}</p>
  <a href="{{ route('services.index') }}" class="btn btn-secondary">Back to Services</a>
</div>
@endsection