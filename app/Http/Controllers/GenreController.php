<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use Illuminate\Http\Request;
use PhpParser\Node\Expr\PostDec;

class GenreController extends Controller
{
    // gets all genres
    public function index()
    {
        return response()->json(Genre::all());
    }

    // get genre by Id
    public function show(int $id)
    {
        $genre = Genre::with('movies')->where('id', $id)->first();
        $result = $genre->toArray();
        $result['movies'] = $genre->movies->map(function ($movie) {
            return ['id' => $movie->id, 'title' =>$movie->title];
        });
        return $result;
    }
}
