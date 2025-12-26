@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Manage Activities</h2>
        <a href="{{ route('admin.activities.create') }}" class="btn btn-primary">Add New Activity</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Details</th>
                        <th>Status</th>
                        <th>Order</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $activity)
                    <tr>
                        <td>
                            @if($activity->image_path)
                                <img src="{{ asset('storage/' . $activity->image_path) }}" alt="{{ $activity->title }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;">
                            @else
                                <div style="width: 60px; height: 60px; background: #ddd; border-radius: 4px;"></div>
                            @endif
                        </td>
                        <td>{{ $activity->title }}</td>
                        <td>{{ Str::limit($activity->details, 50) }}</td>
                        <td>
                            <span class="badge bg-{{ $activity->is_active ? 'success' : 'secondary' }}">
                                {{ $activity->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>{{ $activity->display_order }}</td>
                        <td>
                            <a href="{{ route('admin.activities.edit', $activity) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.activities.destroy', $activity) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this activity?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No activities found. <a href="{{ route('admin.activities.create') }}">Create one</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
