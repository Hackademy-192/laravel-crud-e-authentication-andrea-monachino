<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function profile()
    {
        return view('profile.userProfile');
    }

    public function deleteUser(Request $request)
    {
        $user = Auth::user();

        foreach ($user->articles as $article) {
            $article->user()->dissociate();
            $article->save();
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('homepage')->with('status', 'Il tuo account è stato cancellato correttamente');
    }
}
