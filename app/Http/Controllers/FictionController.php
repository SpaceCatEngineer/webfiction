<?php

namespace App\Http\Controllers;

use App\Models\Fiction;
use Illuminate\Http\Request;

class FictionController extends Controller
{
    public function index() {
        // route -> /fictions/
        $fictions = Fiction::orderBy('created_at', 'desc')->get();
        return view('fictions', ["fictions" => $fictions]);
    }

    public function show($id) {
        // route -> /fictions/{id}
        $fiction = Fiction::findOrFail($id);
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
