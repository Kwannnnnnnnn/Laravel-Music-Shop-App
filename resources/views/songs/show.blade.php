@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">{{ $song->title }}</h4>

    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <div class="row">
        <!-- Image card -->
        <div class="col-md-4 mb-3">
            <div class="card">
                @if ($song->cover_image)
                    <img src="{{ asset('storage/' . $song->cover_image) }}" class="card-img-top img-fluid" alt="Cover Image">
                @else
                    <img src="https://via.placeholder.com/400x600?text=No+Cover" class="card-img-top img-fluid" alt="No Cover">
                @endif
                <div class="card-body">
                    <p class="card-text text-muted mb-0">Cover Image</p>
                </div>
            </div>
        </div>

        <!-- Details -->
        <div class="col-md-8">
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">{{ $song->title }}</h5>

                    <ul class="list-group list-group-flush mb-3">
                        <li class="list-group-item"><strong>Artist:</strong> {{ $song->artist ?? '-' }}</li>
                        <li class="list-group-item">
                            <strong>Release:</strong>
                            {{ $song->release_date ? \Carbon\Carbon::parse($song->release)->format('d-m-Y') : '-' }}
                        </li>
                        <li class="list-group-item"><strong>Price:</strong> {{ $song->price ?? '-' }}</li>
                        <li class="list-group-item"><strong>Genre:</strong> {{ $song->genre->name ?? '-' }}</li>
                    </ul>

                    <div class="mb-3">
                        <strong>Description</strong>
                        <p class="mt-2">{{ $song->description ?? '-' }}</p>
                    </div>

                    <div class="d-flex gap-2">
                        <a href="{{ route('songs.index') }}" class="btn btn-sm btn-secondary">Back</a>
                        <a href="{{ route('songs.edit', $song->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('songs.destroy', $song->id) }}" method="POST" onsubmit="return confirm('Apakah anda yakin ?');" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- optional metadata -->
            <div class="text-muted small">
                <span>Created: {{ $song->created_at ? \Carbon\Carbon::parse($song->created_at)->diffForHumans() : '-' }}</span>
            </div>
        </div>
    </div>
</div>
@endsection