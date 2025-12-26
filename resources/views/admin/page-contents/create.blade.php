@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Add New Page Section</div>
                <div class="card-body">
                    <form action="{{ route('admin.page-contents.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="section_key" class="form-label">Section Key *</label>
                            <input type="text" class="form-control @error('section_key') is-invalid @enderror" id="section_key" name="section_key" value="{{ old('section_key') }}" required>
                            <small class="text-muted">Unique identifier (e.g., 'testimonials', 'features')</small>
                            @error('section_key')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="title" class="form-label">Title *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">Content *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="6" required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Create Section</button>
                            <a href="{{ route('admin.page-contents.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
