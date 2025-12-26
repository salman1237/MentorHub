@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Mentors</h5>
                    <a href="{{ route('admin.mentors.create') }}" class="btn btn-primary btn-sm">Add New Mentor</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Designation</th>
                                    <th>Company</th>
                                    <th>Order</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($mentors as $mentor)
                                <tr>
                                    <td>{{ $mentor->id }}</td>
                                    <td>{{ $mentor->name }}</td>
                                    <td>{{ $mentor->designation }}</td>
                                    <td>{{ $mentor->company }}</td>
                                    <td>{{ $mentor->display_order }}</td>
                                    <td>
                                        <span class="badge {{ $mentor->is_active ? 'bg-success' : 'bg-danger' }}">
                                            {{ $mentor->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.mentors.edit', $mentor) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.mentors.destroy', $mentor) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No mentors found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
