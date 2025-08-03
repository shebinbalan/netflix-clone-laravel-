@extends('admin-module.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Edit Video</h3>
        <a href="{{ route('admin.videos.index') }}" class="btn btn-secondary">← Back</a>
    </div>

    <form method="POST" action="{{ route('admin.videos.update', $video) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $video->title) }}" required>
        </div>

        <div class="mb-3">
    <label for="tags" class="form-label">Tags</label>
    <select name="tags[]" id="tags" class="form-select" multiple>
        @foreach($tags as $tag)
            <option value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $video->tags->pluck('id')->toArray() ?? [])) ? 'selected' : '' }}>
                {{ $tag->name }}
            </option>
        @endforeach
    </select>
</div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control">{{ old('description', $video->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-select" required>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ $cat->id == $video->category_id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
              <div class="mb-3">
    <label for="duration" class="form-label">Duration (seconds)</label>
    <input type="number" class="form-control" name="duration" value="{{ old('duration', $video->duration) }}">
</div>


        <div class="mb-3">
    <label for="label" class="form-label">Label</label>
    <select class="form-select" name="label">
        <option value="">None</option>
        <option value="popular" {{ $video->label == 'popular' ? 'selected' : '' }}>Popular</option>
        <option value="trending" {{ $video->label == 'trending' ? 'selected' : '' }}>Trending</option>
        <option value="tv" {{ $video->label == 'tv' ? 'selected' : '' }}>TV Show</option>
        <option value="blockbuster" {{ $video->label == 'blockbuster' ? 'selected' : '' }}>Blockbuster</option>
        <option value="original" {{ $video->label == 'original' ? 'selected' : '' }}>Original</option>
    </select>
</div>
<div class="mb-3">
    <label>Preview Clip (optional, .mp4)</label>
    <input type="file" name="preview" class="form-control" accept="video/mp4">
</div>

        <div class="mb-3">
            <label>Replace Video (optional)</label>
            @if($video->file_path)
                <div class="mb-2">
                    <video width="320" controls>
                        <source src="{{ asset('storage/' . $video->file_path) }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            @endif
            <input type="file" name="file" class="form-control">
        </div>

        <div class="mb-3">
    <label>Replace Thumbnail (optional)</label>
    @if($video->thumbnail)
        <div class="mb-2">
            <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="Thumbnail" class="img-thumbnail" style="max-width: 200px;">
        </div>
    @endif
    <input type="file" name="thumbnail" class="form-control">
</div>

<label>Publish At (optional):</label>
<input type="datetime-local" name="publish_at" class="form-control" value="{{ old('publish_at', optional($video->publish_at)->format('Y-m-d\TH:i')) }}">

        <button class="btn btn-success">Update</button>
    </form>
</div>
@endsection
