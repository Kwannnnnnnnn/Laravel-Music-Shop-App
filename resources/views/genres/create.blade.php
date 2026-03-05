@extends('layouts.app')

@section('content')
<h4>Create Genre</h4>
<div class="container mt-5 mb-5">
    <form action="{{ route('genres.store') }}" method="POST">
    @csrf
    <div class="form-group mb-3">
        <label for="genre">Genre</label>
        <input type="text" name="genre" id="genre" class="form-control @error('genre') is-invalid @enderror" value="{{ old('genre') }}" >
     <!-- tampilkan pesan error -->
     @error('genre')
        <div class="alert alert-danger mt-2">
            {{ $message }}
        </div>
        @enderror
    </div>
    <div class="form-group mb-3">
        <label for="description">Description</label>
        <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <button type="submit" class="btn btn-md btn-primary me-3">Save</button>
     <button type="reset" class="btn btn-md btn-primary me-3">Reset</button>
</form>
</div>
@endsection