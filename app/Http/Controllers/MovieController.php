<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // gets all movies
    public function index()
    {
        return response()->json(Movie::all());
    }

    // gets a movie by id
    public function show(int $id)
    {
        $movie = Movie::with('genres')->where('id', $id)->first();
        $result = $movie->toArray();
        $result['genres'] = $movie->genres->pluck('name');
        return $result;
    }

    // creates a new movie
    public function store(Request $request)
    {
        $movie = new Movie();
        $movie->title = $request->title;
        $movie->release_year = $request->release_year;
        $movie->save();

        // save genres related to movie
        $movie->genres()->attach($request->genres);

        $result = $movie->toArray();
        $result['genres'] = $movie->genres->pluck('name');

        return response()->json($result, 201);
    }

    // updates movie
    public function update(int $id, Request $request)
    {
        $movie = Movie::find($id);

        if (is_null($movie)) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        if (isset($request->title)) {
            $movie->title = $request->title;
        }

        if (isset($request->release_year)) {
            $movie->release_year = $request->release_year;
        }

        if (isset($request->genres)) {
            $movie->genres = $request->genres;
        }
        $movie->save();

        return response()->json($movie);
    }

    // deletes movie
    public function destroy (int $id)
    {
        $movie = Movie::find($id);
        if (is_null($movie)) {
            return response()->json(['error' => 'Movie not found'], 404);
        }
        $movie->genres()->detach();
        $movie->delete();
        return response()->noContent();
    }
}
