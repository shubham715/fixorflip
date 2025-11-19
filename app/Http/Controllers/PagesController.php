<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RequestQuote;
use App\Models\ContactForm;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Models\Product;


class PagesController extends Controller
{
   
    public function home()
    {
        $meta = [
            'title' => 'Curetino',
            'description' => 'Curetino',
            'keywords' => 'Curetino',
        ];

        return view('pages.home', compact('meta'));
    }

}
