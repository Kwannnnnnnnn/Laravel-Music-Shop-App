<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class SongController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $songs = Song::with('genre')->get();
        return view('songs.index', compact('songs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $genres = Genre::all();
        return view('songs.create', compact('genres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'release_date' => 'nullable|date',
            'price' => 'required|string|unique:songs,price|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'genre_id' => 'required|exists:genres,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            Song::create($validated);

            return redirect()->route('songs.index')->with('success', 'song created successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to create song: ' . $e->getMessage());
            return redirect()->route('songs.create')->with('error', 'Failed to create song. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Song $song)
    {
        try {
            return view('songs.show', compact('song'));
        } catch (\Exception $e) {
            Log::error('Failed to retrieve song: ' . $e->getMessage());
            return redirect()->route('songs.index')->with('error', 'Failed to retrieve song. Please try again.');
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Song $song)
    {
        $genres = Genre::all();
        return view('songs.edit', compact('song', 'genres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Song $song)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'release_date' => 'nullable|date',
            'price' => 'required|string|unique:songs,price,' . $song->id . '|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'y_id' => 'required|exists:genres,id',
        ]);

        try {
            if ($request->hasFile('cover_image')) {
                // Delete the old cover image if it exists
                if ($song->cover_image) {
                    Storage::disk('public')->delete($song->cover_image);
                }
                $validated['cover_image'] = $request->file('cover_image')->store('cover_images', 'public');
            }

            $song->update($validated);

            return redirect()->route('songs.index')->with('success', 'Song updated successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to update song: ' . $e->getMessage());
            return redirect()->route('songs.edit', $song->id)->with('error', 'Failed to update song. Please try again.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Song $song)
    {
        try {
            // Delete the cover image if it exists
            if ($song->cover_image) {
                Storage::disk('public')->delete($song->cover_image);
            }

            $song->delete();

            return redirect()->route('songs.index')->with('success', 'Song deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Failed to delete song: ' . $e->getMessage());
            return redirect()->route('songs.index')->with('error', 'Failed to delete song. Please try again.');
        }
    }
    public function welcome(Request $request)
    {
        try {
            $search = $request->input('search');
            $songs = Song::when($search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%");
            })->get();

            return view('welcome', compact('songs', 'search'));
        } catch (\Exception $e) {
            Log::error('Failed to load welcome page: ' . $e->getMessage());
            return redirect()->route('songs.index')->with('error', 'Failed to load songs. Please try again.');
        }
    }

    public function showUser($id)
    {
        $song = Song::with('genre')->findOrFail($id);
        return view('songs.showuser', compact('song'));
    }
}