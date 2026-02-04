<?php

namespace App\Http\Controllers;

use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Content::with('page');

        // Filtro por título
        if ($request->has('titulo') && $request->titulo) {
            $query->where('titulo', 'like', '%' . $request->titulo . '%');
        }

        // Filtro por página pai
        if ($request->has('page_id') && $request->page_id) {
            $query->where('page_id', $request->page_id);
        }

        // Filtro por data
        if ($request->has('data') && $request->data) {
            $query->whereDate('created_at', $request->data);
        }

        $contents = $query->orderBy('created_at', 'desc')->get();

        return response()->json($contents);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'page_id' => 'required|exists:pages,id',
            'titulo' => 'required|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'texto' => 'required|string',
            'imagem' => 'nullable|file|image|mimes:jpeg,png,gif,webp|max:2048',
            'legenda_imagem' => 'nullable|string|max:255',
            'rodape' => 'nullable|string',
            'publicado' => 'boolean',
        ]);

        $imagemPath = null;
        if ($request->hasFile('imagem')) {
            $imagemPath = $request->file('imagem')->store('contents', 'public');
        }

        $content = Content::create([
            'page_id' => $request->page_id,
            'titulo' => $request->titulo,
            'subtitulo' => $request->subtitulo,
            'texto' => $request->texto,
            'imagem' => $imagemPath,
            'legenda_imagem' => $request->legenda_imagem,
            'rodape' => $request->rodape,
            'publicado' => $request->publicado ?? false,
        ]);

        return response()->json($content->load('page'), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $content = Content::with('page')->find($id);
        
        if (!$content) {
            return response()->json(['message' => 'Conteúdo não encontrado'], 404);
        }

        return response()->json($content);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $content = Content::find($id);
        
        if (!$content) {
            return response()->json(['message' => 'Conteúdo não encontrado'], 404);
        }

        $request->validate([
            'page_id' => 'required|exists:pages,id',
            'titulo' => 'required|string|max:255',
            'subtitulo' => 'nullable|string|max:255',
            'texto' => 'required|string',
            'imagem' => 'nullable|file|image|mimes:jpeg,png,gif,webp|max:2048',
            'legenda_imagem' => 'nullable|string|max:255',
            'rodape' => 'nullable|string',
            'publicado' => 'boolean',
        ]);

        $imagemPath = $content->imagem;
        if ($request->hasFile('imagem')) {
            if ($content->imagem) {
                Storage::disk('public')->delete($content->imagem);
            }
            $imagemPath = $request->file('imagem')->store('contents', 'public');
        }

        $content->update([
            'page_id' => $request->page_id,
            'titulo' => $request->titulo,
            'subtitulo' => $request->subtitulo,
            'texto' => $request->texto,
            'imagem' => $imagemPath,
            'legenda_imagem' => $request->legenda_imagem,
            'rodape' => $request->rodape,
            'publicado' => $request->publicado ?? false,
        ]);

        return response()->json($content->load('page'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $content = Content::find($id);
        
        if (!$content) {
            return response()->json(['message' => 'Conteúdo não encontrado'], 404);
        }

        $content->delete();
        
        return response()->json(null, 204);
    }
}
