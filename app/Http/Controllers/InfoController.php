<?php

namespace App\Http\Controllers;

class InfoController extends Controller
{
    public function about()   { return view('info.about'); }
    public function privacy() { return view('info.privacy'); }
    public function terms()   { return view('info.terms'); }
    public function faq()     { return view('info.faq'); }
}
