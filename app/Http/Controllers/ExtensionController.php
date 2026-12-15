<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExtensionRequest;
use App\Models\Extension;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ExtensionController extends Controller
{
    public function index(): View
    {
        // withCount() ajoute un attribut cards_count, calculé dans la même requête SQL
        $extensions = Extension::withCount('cards')
            ->orderBy('release_date')
            ->paginate(15);

        return view('extensions.index', ['extensions' => $extensions]);
    }

    public function create(): View
    {
        return view('extensions.create', ['extension' => new Extension]);
    }

    public function store(ExtensionRequest $request): RedirectResponse
    {
        $extension = Extension::create($request->validated());

        return redirect()->route('extensions.show', $extension)->with('success', 'Extension créée.');
    }

    public function show(Extension $extension): View
    {
        // Les cartes de l'extension, avec leurs types chargés en une fois (évite le problème N+1)
        $cards = $extension->cards()
            ->with('types')
            ->orderBy('id')
            ->paginate(20);

        return view('extensions.show', [
            'extension' => $extension,
            'cards' => $cards,
        ]);
    }

    public function edit(Extension $extension): View
    {
        return view('extensions.edit', ['extension' => $extension]);
    }

    public function update(ExtensionRequest $request, Extension $extension): RedirectResponse
    {
        $extension->update($request->validated());

        return redirect()->route('extensions.show', $extension)->with('success', 'Extension modifiée.');
    }

    public function destroy(Extension $extension): RedirectResponse
    {
        // Les cartes de l'extension sont supprimées en cascade par la base
        $extension->delete();

        return redirect()->route('extensions.index')->with('success', 'Extension supprimée.');
    }
}
