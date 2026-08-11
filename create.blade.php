<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artista;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function index(): View
    {
        $albuns = Album::with('artista')->orderBy('nome')->get();

        return view('albuns.index', compact('albuns'));
    }

    public function create(): View
    {
        $artistas = Artista::orderBy('nome')->get();

        return view('albuns.create', compact('artistas'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'artista_id' => ['required', 'exists:artistas,id'],
            'url_imagem' => ['required', 'url', 'max:2048'],
        ]);

        Album::create($dados);

        return redirect()
            ->route('albuns.index')
            ->with('sucesso', 'Álbum cadastrado com sucesso.');
    }

    public function show(Album $album): View
    {
        $album->load('artista');

        return view('albuns.show', compact('album'));
    }

    public function edit(Album $album): View
    {
        $artistas = Artista::orderBy('nome')->get();

        return view('albuns.edit', compact('album', 'artistas'));
    }

    public function update(Request $request, Album $album): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:255'],
            'artista_id' => ['required', 'exists:artistas,id'],
            'url_imagem' => ['required', 'url', 'max:2048'],
        ]);

        $album->update($dados);

        return redirect()
            ->route('albuns.index')
            ->with('sucesso', 'Álbum atualizado com sucesso.');
    }

    public function destroy(Album $album): RedirectResponse
    {
        $album->delete();

        return redirect()
            ->route('albuns.index')
            ->with('sucesso', 'Álbum removido com sucesso.');
    }
}
