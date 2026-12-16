<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index() {
        return "Hello World";
    }

    public function home() {
        $names = ['Kryzza', 'Erin', 'Renz', 'Eunice', 'Mark'];
        //$name = "Kryzza";
        return view ("home", compact ("names"));
    }

    public function about() {
        $about = ['Mass', 'Ter'];
        return view("about", compact ("about"));
    }

    public function contact() {
        return view("contact");
    }
}


