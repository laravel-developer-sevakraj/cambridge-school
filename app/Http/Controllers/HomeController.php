<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use View;

class HomeController extends Controller
{
    // public function homelayout(){
    //     return View('home.homelayout');
    // }
       public function index(){
        return View('home.index');
    }
    public function about(){
        return View('home.about');
    }
    public function message(){
        return View('home.message');
    }
    public function facilities(){
        return View('home.facilities');
    }
    public function admission(){
        return View('home.admission');
    }

     public function fees(){
        return View('home.fees');
    }
    public function topper(){
        return View('home.topper');
    }
    public function gallery(){
        return View('home.gallery');
    }

    public function booklist(){
        return View('home.booklist');
    }

    public function publicdisclosure(){
        return View('home.publicdisclosure');
    }

     public function transfercertificate(){
        return View('home.transfercertificate');
    }

    



    public function videogallery(){
        return View('home.videogallery');
    }

    

}
