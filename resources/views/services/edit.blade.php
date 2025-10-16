@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Edit Service</h2>
  <form method="POST" action="{{ route('services.update', $service->id) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ $service->title }}" required>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required>{{ $service->description }}</textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>
@endsection