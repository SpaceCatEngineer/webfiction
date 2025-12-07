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

    public function show($id) {
        // route -> /fictions/{id}
        $fiction = Fiction::with('user')->findOrFail($id);
        return view('fic', ["fiction" => $fiction]);
    }

    public function create() {
        // route -> /create
        return view('create');
    }

    public function home() {
        return view('home');
    }
}
