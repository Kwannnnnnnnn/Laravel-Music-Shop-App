@extends('layouts.app')

@section('content')
<h4>List Genres</h4>
<a href="{{ route('genres.create') }}" class="btn btn-sm btn-primary">Add Genre</a>
<br/><br />
<!-- Include Alert Messages -->
@include('layouts.alert')

<table class="table">
    <thead>
        <tr>
            <th scope="col">Genre</th>
            <th scope="col">Description</th>
            <th scope="col">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($genres as $genre)
        <tr>
            <td>{{ $genre->genre }}</td>
            <td>{{ $genre->description }}</td>
            <td>
                <a href="{{ route('genres.show',$genre->id) }}" class="btn btn-sm btn-info">View</a>
                <a href="{{ route('genres.edit',$genre->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form onsubmit="return confirm('Apakah anda yakin ?');" action="{{ route('genres.destroy',$genre->id) }}" method="POST" style="display:inline;">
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
@endsection