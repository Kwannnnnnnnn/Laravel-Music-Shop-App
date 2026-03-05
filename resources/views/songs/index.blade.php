@extends('layouts.app')

@section('content')
<div class="container my-4">
    <h4 class="mb-3">songs</h4>
    <!-- Include Alert Messages -->
    @include('layouts.alert')

    <a href="{{ route('songs.create') }}" class="btn btn-sm btn-primary mb-3">Add song</a>

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Artist</th>
                <th scope="col">Release Date</th>
                <th scope="col">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($songs as $song)
            <tr>
                <td>{{ $song->title }}</td>
                <td>{{ $song->artist }}</td>
                <td>{{ $song->release_date ? \Carbon\Carbon::parse($song->release_date)->format('d-m-Y') : '-' }}</td>
                <td>
                    <a href="{{ route('songs.show', $song->id) }}" class="btn btn-sm btn-info">View</a>
                    <a href="{{ route('songs.edit', $song->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('songs.destroy', $song->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah anda yakin ?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
                                    <div class="alert alert-info">
                                        data masih kosong.
                                    </div>
            @endforelse
        </tbody>
    </table>
</div>
@endsection