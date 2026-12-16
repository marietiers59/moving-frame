<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;

class OeuvreController extends Controller
{
    public function show(Oeuvre $oeuvre){
        return view('oeuvres.show', ['oeuvre' => $oeuvre]);
    }
}
