<?php

namespace App\Http\Controllers;


use App\View\Components\FormFields\User;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::orderBy('name')->paginate(6);
        return view('users.index', compact('users'));
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {

        $user = User::with([ 'comics','comics.tags'])->findOrFail($id);
        return view('users.show', compact('user'));
    }


}
