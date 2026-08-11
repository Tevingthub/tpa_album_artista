<?php

namespace App\Http\Controllers;

use App\Models\Artista;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtistaController extends Controller
{
    public function index(): View
    {
        $artistas = Artista::withCount('albuns')->orderBy('nome')->get();

        return view('artistas.index', compact('artistas'));
    }

    public function create(): View
    {
        return view('artistas.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
        ]);

        Artista::create($dados);

        return redirect()
            ->route('artistas.index')
            ->with('sucesso', 'Artista cadastrado com sucesso.');
    }

    public function show(Artista $artista): View
    {
        $artista->load('albuns');

        return view('artistas.show', compact('artista'));
    }
}
