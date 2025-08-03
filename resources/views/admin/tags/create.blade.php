@extends('admin-module.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">
        {{ isset($tag) ? 'Edit Tag' : 'Create Tag' }}
    </h3>
    <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i> Back to Tags
    </a>
</div>

<form method="POST" action="{{ isset($tag) ? route('admin.tags.update', $tag) : route('admin.tags.store') }}">
    @csrf
    @if(isset($tag)) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $tag->name ?? '') }}" required>
    </div>

    

    <button class="btn btn-success">
        <i class="bi bi-save me-1"></i> Save
    </button>
</form>

@endsection
