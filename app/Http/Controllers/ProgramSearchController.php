<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Program;
use App\Models\Donasi;

class ProgramSearchController extends Controller
{
    public function search(Request $request)
    {
        $q = $request->q;

        $results = Program::where(function ($query) use ($q) {
            $query->where('judul', 'like', "%$q%")
                  ->orWhere('kategori', 'like', "%$q%")
                  ->orWhere('deskripsi', 'like', "%$q%");
        })
        ->where(function ($query) {
            $query->whereHas('donasis', function ($q) {
                    $q->where('metode', 'online');
                })
                ->orWhereHas('donasiOffline', function ($q) {
                    $q->where('metode', 'cash');
                });
        })
        ->with('donasiOffline') // penting untuk blade
        ->latest()
        ->get();
        

        return view('search.result', compact('results', 'q'));
    }

    


}