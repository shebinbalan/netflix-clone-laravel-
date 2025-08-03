@extends('admin-module.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Add New Video</h3>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">← Back to List</a>
    </div>

    {{-- Display validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.videos.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        @php
    $selectedTags = old('tags', isset($video) ? $video->tags->pluck('id')->toArray() : []);
@endphp

<div class="mb-3">
    <label for="tags" class="form-label">Tags</label>
    <select name="tags[]" id="tags" class="form-select" multiple>
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}" {{ in_array($tag->id, $selectedTags) ? 'selected' : '' }}>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
</div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

      <div class="mb-3">
    <label for="duration" class="form-label">Duration (seconds)</label>
    <input type="number" class="form-control" name="duration" value="{{ old('duration') }}">
</div>


     <div class="mb-3">
    <label for="label" class="form-label">Label</label>
    <select class="form-select" name="label">
        <option value="">None</option>
        <option value="popular" {{ old('label') == 'popular' ? 'selected' : '' }}>Popular</option>
        <option value="trending" {{ old('label') == 'trending' ? 'selected' : '' }}>Trending</option>
        <option value="tv" {{ old('label') == 'tv' ? 'selected' : '' }}>TV Show</option>
        <option value="blockbuster" {{ old('label') == 'blockbuster' ? 'selected' : '' }}>Blockbuster</option>
        <option value="original" {{ old('label') == 'original' ? 'selected' : '' }}>Original</option>
    </select>
</div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                <option value="">-- Choose --</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
    <label>Preview Clip (optional, .mp4)</label>
    <input type="file" name="preview" class="form-control" accept="video/mp4">
</div>

        <div class="mb-3">
            <label>Upload Video (.mp4)</label>
            <input type="file" name="file" class="form-control" accept="video/mp4" required>
        </div>

        <div class="mb-3">
            <label>Thumbnail (optional)</label>
            <input type="file" name="thumbnail" class="form-control" accept="image/*">
        </div>

        <label>Publish At (optional):</label>
<input type="datetime-local" name="publish_at" class="form-control"
    value="{{ old('publish_at', isset($video) && $video->publish_at ? $video->publish_at->format('Y-m-d\TH:i') : '') }}">

        <button class="btn btn-success">Upload</button>
    </form>
</div>
@endsection
