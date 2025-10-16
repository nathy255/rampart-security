@extends('layouts.app')

@section('content')
<div class="container py-4">
  <h2 class="mb-4">Team Members</h2>
  <a href="{{ route('team-members.create') }}" class="btn btn-primary mb-3">Add New Member</a>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Name</th>
        <th>Role</th>
        <th>Photo</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      @foreach($teamMembers as $member)
      <tr>
        <td>{{ $member->name }}</td>
        <td>{{ $member->role }}</td>
        <td><img src="{{ $member->photo }}" width="80"></td>
        <td>
          <a href="{{ route('team-members.edit', $member->id) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('team-members.destroy', $member->id) }}" method="POST" class="d-inline">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this member?')">Delete</button>
          </form>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
</div>
@endsection