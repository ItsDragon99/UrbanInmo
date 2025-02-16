<?php

namespace App\Http\Controllers;

use App\Models\RealEstate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public const TABS = ['overview' => 'Resumen', 'users' => 'Usuarios', 'properties' => 'Inmuebles', 'account' => 'Mi cuenta'];

    public function __invoke(Request $request): View
    {
        $tab = array_key_exists($request->query('tab'), self::TABS) ? $request->query('tab') : 'overview';

        return view('pages.admin', [
            'tab' => $tab,
            'titles' => self::TABS,
            'counts' => ['users' => User::count(), 'properties' => RealEstate::count()],
        ]);
    }
}
