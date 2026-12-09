<?php

namespace App\Http\Controllers;

use App\Http\Requests\TypeRequest;
use App\Models\Type;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $types = Type::withCount('cards')
            ->orderBy('id')
            ->paginate(15);

        return view('types.index', ['types' => $types]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('types.create', ['type' => new Type]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TypeRequest $request): RedirectResponse
    {
        $type = Type::create($request->validated());

        return redirect()->route('types.show', $type)->with('success', 'Type créé.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Type $type): View
    {
        $cards = $type->cards()
            ->with('extension')
            ->orderBy('id')
            ->paginate(20);

        return view('types.show', [
            'type' => $type,
            'cards' => $cards
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Type $type): View
    {
        return view('types.edit', ['type' => $type]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TypeRequest $request, Type $type): RedirectResponse
    {
        $type->update($request->validated());

        return redirect()->route('types.show', $type)->with('success', 'Type modifié.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Type $type): RedirectResponse
    {
        $type->delete();

        return redirect()->route('types.index')->with('success', 'Type supprimé.');
    }
}
