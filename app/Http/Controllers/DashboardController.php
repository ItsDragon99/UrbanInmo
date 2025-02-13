<?php

namespace App\Http\Controllers;

use App\Livewire\Profile;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        return view('pages.dashboard', [
            'user' => $user,
            'tab' => in_array($request->query('tab'), Profile::TABS, true) ? $request->query('tab') : 'overview',
            'counts' => [
                'properties' => $user->realEstates()->count(),
                'messages' => $user->messages()->count(),
            ],
        ]);
    }
}
