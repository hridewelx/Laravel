<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductClientController extends Controller
{
    public function index()
    {
        return view('client.index');
    }

    public function create()
    {
        return view('client.create');
    }

    public function edit($id)
    {
        return view('client.edit', compact('id'));
    }
}
