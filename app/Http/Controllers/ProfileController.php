<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class ProfileController extends Controller
{
    public function index()
    {
        $users = User::with('profile')->paginate(10);
        return view('profiles.index', compact('users'));
    }
}
