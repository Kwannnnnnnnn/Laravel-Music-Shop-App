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
                            <strong>Release Date:</strong>
                            {{ $song->release_date ? \Carbon\Carbon::parse($song->release_date)->format('d-m-Y') : '-' }}
                        </li>
                        <li class="list-group-item"><strong>Price:</strong> {{ $song->price ?? '-' }}</li>
                        <li class="list-group-item"><strong>Genre:</strong> {{ $song->genre->genre ?? '-' }}</li>
                    </ul>

                    <div class="mb-3">
                        <strong>Description</strong>
                        <p class="mt-2">{{ $song->description ?? '-' }}</p>
                    </div>

                    <!-- Add to Cart Form -->
        <form action="{{ route('cart.store') }}" method="POST" class="mt-4">
            @csrf
            <input type="hidden" name="song_id" value="{{ $song->id }}">
            <div class="mb-3">
            <label for="quantity" class="form-label">Quantity</label>
            <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control w-25">
            </div>
            <button type="submit" class="btn btn-sm btn-primary">Add to Cart</button>
            
        </form>

        <br>
        
                    <div class="d-flex gap-2">
                        <a href="{{ url('/') }}" class="btn btn-sm btn-secondary">Back</a>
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