@extends('layouts.app')

@section('content')
<div class="container">
  <h2>Add New Service</h2>
  <form method="POST" action="{{ route('services.store') }}">
    @csrf
    <div class="mb-3">
      <label for="title" class="form-label">Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label for="description" class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4" required></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save</button>
  </form>
</div>
@endsection