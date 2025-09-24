<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function register()
    {
        $user = Auth::user();
        if ($user->role === 'user') {
            $user->role = 'seller';
            $user->save();
            return redirect()->route('dashboard')->with('success', 'Selamat! Anda sekarang adalah seorang seller.');
        }
        return redirect()->route('dashboard')->with('error', 'Anda sudah menjadi seller atau admin.');
    }
}