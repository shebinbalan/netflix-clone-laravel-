@extends('layouts.frontend')

@section('content')
<div class="container">
    <h4>Edit Comment</h4>

    <form action="{{ route('comments.update', $comment->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="content" class="form-label">Comment</label>
            <textarea name="body" class="form-control" rows="3" required>{{ old('body', $comment->body) }}</textarea>
        </div>

        <div class="mb-3">
            <label for="rating" class="form-label">Rating (1 to 5)</label>
            <select name="rating" class="form-select">
                <option value="">No rating</option>
                @for ($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" {{ $comment->rating == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Comment</button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
