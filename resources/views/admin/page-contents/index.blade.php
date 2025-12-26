@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5>Page Contents</h5>
                    <a href="{{ route('admin.page-contents.create') }}" class="btn btn-primary btn-sm">Add New Section</a>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Section Key</th>
                                    <th>Title</th>
                                    <th>Content Preview</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($contents as $content)
                                <tr>
                                    <td><code>{{ $content->section_key }}</code></td>
                                    <td>{{ $content->title }}</td>
                                    <td>{{ Str::limit($content->content, 100) }}</td>
                                    <td>
                                        <a href="{{ route('admin.page-contents.edit', $content) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('admin.page-contents.destroy', $content) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">No page contents found.</td>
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
