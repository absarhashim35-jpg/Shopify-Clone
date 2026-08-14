<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Music;
use App\Models\Album;

class Website extends Controller
{
    public function index()
    {
        return view('Website.index');
    }

    public function signup()
    {
        return view('Website.signup');
    }

    public function albums()
    {
        $albums = Album::with('artist')->latest()->get();
        return view('Website.albums', compact('albums'));
    }

    public function videos()
    {
        return view('Website.videos');
    }

    public function music()
    {
        $musics = Music::with(['artist', 'genre', 'year'])->latest()->get();
        return view('Website.music', compact('musics'));
    }

    public function faq()
    {
        return view('Website.faq');
    }

    public function helpCenter()
    {
        return view('Website.help-center');
    }

    public function support()
    {
        return view('Website.support');
    }

    public function terms()
    {
        return view('Website.terms');
    }

    public function privacyPolicy()
    {
        return view('Website.privacy-policy');
    }

    public function reportProblem()
    {
        return view('Website.report-problem');
    }

    public function step1()
    {
        return view('Website.step1');
    }

    public function step2()
    {
        return view('Website.step2');
    }

    public function step3()
    {
        return view('Website.step3');
    }
}
