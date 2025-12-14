<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FilmController extends Controller
{
    private $apiUrl = "http://localhost:3000/films";

    public function index()
    {
        $response = Http::get($this->apiUrl);
        $films = $response->json();
        return view('films.index', compact('films'));
    }

    public function store(Request $request)
    {
        Http::post($this->apiUrl, [
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'tanggal_rilis' => $request->tanggal_rilis,
            'rating' => $request->rating
        ]);

        return redirect('/');
    }

    public function edit($id)
    {
        $response = Http::get($this->apiUrl);
        $film = collect($response->json())->firstWhere('id', $id);

        return view('films.edit', compact('film'));
    }

    public function update(Request $request, $id)
    {
        Http::put($this->apiUrl.'/'.$id, [
            'nama' => $request->nama,
            'deskripsi' => $request->deskripsi,
            'tanggal_rilis' => $request->tanggal_rilis,
            'rating' => $request->rating
        ]);

        return redirect('/');
    }

    public function destroy($id)
    {
        Http::delete($this->apiUrl.'/'.$id);
        return redirect('/');
    }
}
