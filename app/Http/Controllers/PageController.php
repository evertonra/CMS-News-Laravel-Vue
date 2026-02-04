<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pages = Page::orderBy('order')->get();
        return response()->json($pages);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'status' => 'required|boolean',
        ]);

        // Encontra o maior valor de order atual e adiciona 1
        $maxOrder = Page::max('order');
        $newOrder = $maxOrder !== null ? $maxOrder + 1 : 1;

        $page = Page::create([
            'nome' => $request->nome,
            'status' => $request->status,
            'order' => $newOrder,
        ]);

        return response()->json($page, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|boolean',
        ]);

        $page = Page::find($id);
        if (!$page) {
            return response()->json(['message' => 'Página não encontrada'], 404);
        }

        $page->status = $request->status;
        $page->save();

        return response()->json($page);
    }

    /**
     * Reorder the specified resources in storage.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'pages' => 'required|array',
            'pages.*.id' => 'required|exists:pages,id',
            'pages.*.order' => 'required|integer',
        ]);

        foreach ($request->pages as $pageData) {
            Page::where('id', $pageData['id'])->update(['order' => $pageData['order']]);
        }

        return response()->json(['message' => 'Ordem das páginas atualizada com sucesso!']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $page = Page::find($id);
        $page->delete();
        return response()->json(null, 204);
    }
}
