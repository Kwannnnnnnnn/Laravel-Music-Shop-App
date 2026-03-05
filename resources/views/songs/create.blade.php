@extends('layouts.app')

@section('content')
<h4>Create Song</h4>
<div class="container mt-5 mb-5">
    <form action="{{ route('songs.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group mb-3">
            <label for="title">Title</label>
            <input
                type="text"
                name="title"
                id="title"
                class="form-control @error('title') is-invalid @enderror"
                value="{{ old('title') }}"
            >
            @error('title')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="artist">Artist</label>
            <input
                type="text"
                name="artist"
                id="artist"
                class="form-control @error('artist') is-invalid @enderror"
                value="{{ old('artist') }}"
            >
            @error('artist')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="release_date">Release Date</label>
            <input
                type="date"
                name="release_date"
                id="release_date"
                class="form-control @error('release_date') is-invalid @enderror"
                value="{{ old('release_date') }}"
            >
            @error('release_date')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="price">Price</label>
            <input
                type="text"
                name="price"
                id="price"
                class="form-control @error('price') is-invalid @enderror"
                value="{{ old('price') }}"
            >
            @error('price')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description">Description</label>
            <textarea
                name="description"
                id="description"
                class="form-control @error('description') is-invalid @enderror"
                rows="4"
            >{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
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
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="genre_id">Genre</label>
            <select
                name="genre_id"
                id="genre_id"
                class="form-select @error('genre_id') is-invalid @enderror"
                required
            >
                <option value="">-- Select Genre --</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" {{ old('genre_id') == $genre->id ? 'selected' : '' }}>
                        {{ $genre->genre }}
                    </option>
                @endforeach
            </select>
            @error('genre_id')
                <div class="invalid-feedback d-block mt-1">
                    {{ $message }}
                </div>
            @enderror
        </div>

        <button type="submit" class="btn btn-md btn-primary me-3">Save</button>
        <button type="reset" class="btn btn-md btn-secondary">Reset</button>
    </form>
</div>
@endsection