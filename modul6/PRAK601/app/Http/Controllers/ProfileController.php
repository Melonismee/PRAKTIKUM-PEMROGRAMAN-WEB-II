<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function index()
    {
        $profile = Profile::first();
        return view('beranda', compact('profile'));
    }

    public function profil()
    {
        $profile = Profile::with(['experiences' => function($query) {
            $query->take(4);
        }])->first();

        return view('profil', compact('profile'));
    }

    public function detail($id)
    {
        $experience = Experience::findOrFail($id);

        return view('detail', compact('experience'));
    }
}
