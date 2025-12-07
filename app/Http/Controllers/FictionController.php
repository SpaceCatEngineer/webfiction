<?php

namespace App\Http\Controllers;

use App\Models\Fiction;
use Illuminate\Http\Request;

class FictionController extends Controller
{
    public function index() {
        // route -> /fictions/
        $fictions = Fiction::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('fictions', ["fictions" => $fictions]);
    }

    public function show(Fiction $fiction) {
        // route -> /fictions/{id}
        $fiction->load('user');
        return view('fic', ["fiction" => $fiction]);
    }

    public function create() {
        // route -> /create
        return view('create');
    }

    public function store(Request $request) {
        $validated  = $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'rating' => 'required|integer|between:1,5',
            'user_id' => 'required|integer|exists:users,id'
        ]);

        Fiction::create($validated);

        return redirect()->route('fictions.index')->with('success', 'Fiction created!');
    }

    public function destroy(Fiction $fiction) {
        $fiction->delete();

        return redirect()->route('fictions.index')->with('success', 'Fiction deleted!');
    }

    public function home() {
        return view('home');
    }
}
