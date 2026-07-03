<?php

namespace App\Http\Controllers;

use App\Models\Petani;
use App\Models\Panen;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalPetani = Petani::count();

        $totalPanen = Panen::count();

        $totalLahan = Petani::sum('luas_lahan');

        return view('admin.dashboard', compact(
            'totalPetani',
            'totalPanen',
            'totalLahan'
        ));
    }
}