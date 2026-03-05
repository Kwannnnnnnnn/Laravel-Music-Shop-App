@extends('layouts.app')

@section('content')
<h4>Edit Genre</h4>
<div class="container mt-5 mb-5">
    <form action="{{ route('genres.update',$genre->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="form-group mb-3">
        <label for="genre">Genre</label>
        <input type="text" name="genre" id="genre" class="form-control @error('genre') is-invalid @enderror" value="{{ old('genre',$genre->genre) }}" >
     <!-- tampilkan pesan error -->
     @error('genre')
        <div class="alert alert-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="description">Description</label>
        <textarea name="description" id="description" class="form-control">{{ old('description',$genre->description) }}</textarea>
    </div>
    <button type="submit" class="btn btn-md btn-primary me-3">Save</button>
    <a href="{{ route('genres.index') }}" class="btn btn-secondary ms-2">Cancel</a>
</form>
</div>
@endsection