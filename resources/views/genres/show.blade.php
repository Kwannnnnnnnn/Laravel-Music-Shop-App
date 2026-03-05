@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">Genre Details</h4>

    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <div class="row">
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $genre->genre }}</h5>
                    <hr>
                    <p class="card-text">{{ $genre->description ?? '-' }}</p>

                    <div class="d-flex gap-2 mt-3">
                        <a href="{{ route('genres.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        <a href="{{ route('genres.edit', $genre->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('genres.destroy', $genre->id) }}" method="POST" onsubmit="return confirm('Apakah anda yakin ?');" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="text-muted small">
                <span>Created: {{ $genre->created_at ? \Carbon\Carbon::parse($genre->created_at)->diffForHumans() : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection