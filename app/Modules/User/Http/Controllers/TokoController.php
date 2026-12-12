<?php

namespace App\Modules\User\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Toko;
use Illuminate\Http\Request;

class TokoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $tokos = Toko::withCount('menus')
            ->when($search, function ($query, $search) {
                return $query->where('nama_toko', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('user::toko', compact('tokos', 'search'));
    }
}