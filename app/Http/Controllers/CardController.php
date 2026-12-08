<?php

namespace App\Http\Controllers;

use App\Http\Requests\CardRequest;
use App\Models\Card;
use App\Models\Extension;
use App\Models\Type;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CardController extends Controller
{
    public function index(Request $request): View
    {
        // with() charge les relations en une fois (évite le problème N+1).
        // when() n'ajoute un filtre que si le champ est rempli.
        $cards = Card::with(['extension', 'types'])
            ->when($request->filled('search'), fn ($query) => $query->where('name', 'like', '%'.$request->string('search').'%'))
            ->when($request->filled('extension'), fn ($query) => $query->where('extension_id', $request->integer('extension')))
            ->when($request->filled('type'), fn ($query) => $query->whereRelation('types', 'types.id', $request->integer('type')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('cards.index', [
            'cards' => $cards,
            'extensions' => Extension::orderBy('name')->get(),
            'types' => Type::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('cards.create', $this->formData(new Card));
    }

    public function store(CardRequest $request): RedirectResponse
    {
        $card = Card::create($request->safe()->except('types'));

        // sync() met à jour la table pivot card_type
        $card->types()->sync($request->validated('types', []));

        return redirect()->route('cards.show', $card)->with('success', 'Carte créée.');
    }

    public function show(Card $card): View
    {
        $card->load(['extension', 'types']);

        return view('cards.show', ['card' => $card]);
    }

    public function edit(Card $card): View
    {
        return view('cards.edit', $this->formData($card));
    }

    public function update(CardRequest $request, Card $card): RedirectResponse
    {
        $card->update($request->safe()->except('types'));
        $card->types()->sync($request->validated('types', []));

        return redirect()->route('cards.show', $card)->with('success', 'Carte modifiée.');
    }

    public function destroy(Card $card): RedirectResponse
    {
        // Les lignes de la table pivot sont supprimées en cascade par la base
        $card->delete();

        return redirect()->route('cards.index')->with('success', 'Carte supprimée.');
    }

    /**
     * Données communes aux formulaires de création et de modification.
     */
    private function formData(Card $card): array
    {
        return [
            'card' => $card,
            'extensions' => Extension::orderBy('name')->get(),
            'types' => Type::orderBy('name')->get(),
        ];
    }
}
