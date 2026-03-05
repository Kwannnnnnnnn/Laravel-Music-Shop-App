@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">Edit Song</h4>

    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <form action="{{ route('songs.update', $song->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input
                type="text"
                name="title"
                id="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title', $song->title) }}"
                required
            >
            @error('title')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="artist">Artist</label>
            <input
                type="text"
                name="artist"
                id="artist"
                class="form-control @error('artist') is-invalid @enderror"
                value="{{ old('artist', $song->artist) }}"
                required
            >
            @error('artist')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="release_date">Release Date</label>
            <input
                type="date"
                name="release_date"
                id="release_date"
                class="form-control @error('release_date') is-invalid @enderror"
                value="{{ old('release_date', $song->release_date) }}"
            >
            @error('release_date')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="price">Price</label>
            <input
                type="text"
                name="price"
                id="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price', $song->price) }}"
                required
            >
            @error('price')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea
                name="description"
                id="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="4"
            >{{ old('description', $song->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="cover_image">Cover Image</label>
            <input
                type="file"
                name="cover_image"
                id="cover_image"
                class="form-control @error('cover_image') is-invalid @enderror"
            >
            @error('cover_image')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror

            @if ($song->cover_image)
                <div class="mt-3">
                    <div class="card" style="width: 10rem;">
                        <img src="{{ asset('storage/' . $song->cover_image) }}" class="card-img-top" alt="Cover Image">
                    </div>
                    <small class="text-muted d-block mt-2">Current cover</small>
                </div>
            @endif
        </div>

        <div class="form-group mb-3">
            <label for="genre_id">Genres</label>
            <select
                name="genre_id"
                id="genre_id"
                class="form-select @error('genre_id') is-invalid @enderror"
                required
            >
                <option value="">-- Select Genres --</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" {{ (string) old('genre_id', $song->genre_id) === (string) $genre->id ? 'selected' : '' }}>
                        {{ $genre->genre }}
                    </option>
                @endforeach
            </select>
            @error('genre_id')
                <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('songs.index') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection