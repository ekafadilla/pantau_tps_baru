<?php

namespace App\Http\Controllers;

use App\Models\AktivitasAdmin;
use Illuminate\Http\Request;

class AdminAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $aktivitas = AktivitasAdmin::with('admin')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.aktivitas.index', compact('aktivitas'));
    }
}
