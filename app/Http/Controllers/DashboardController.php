<?php

namespace App\Http\Controllers;

use App\Models\Card;
use App\Models\Extension;
use App\Models\Type;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $lastFiveCards = Card::with(['extension'])
            ->orderByDesc('id')
            ->take(5)
            ->get();

        return view('dashboard', [
            'cards' => Card::count(),
            'extensions' => Extension::count(),
            'types' => Type::count(),
            'lastFiveCards' => $lastFiveCards
        ]);
    }
}
