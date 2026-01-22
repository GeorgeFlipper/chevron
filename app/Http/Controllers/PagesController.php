<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function who_we_are () {
        return view('whoweare');
    }

    public function culture () {
        return view('who-we-are.culture');
    }

    public function brands () {
        return view('who-we-are.our-brands');
    }

    public function leadership () {
        return view('who-we-are.leadership');
    }
    public function history () {
        return view('who-we-are.history');
    }
    public function contact () {
        return view('who-we-are.contact');
    }
    public function what_we_do () {
        return view('what-we-do');
    }
    public function energy () {
        return view('what-we-do.energy');
    }
    public function technology_innovation () {
        return view('what-we-do.technology-and-innovation');
    }

    public function worldwide() {
        return view('worldwide');
    }
    public function sustainability() {
        return view('sustainability');
    }

    public function climate() {
        return view('sustainability.climate');
    }
    public function environment() {
        return view('sustainability.environment');
    }
    public function social_investment() {
        return view('sustainability.social-investment');
    }
}
