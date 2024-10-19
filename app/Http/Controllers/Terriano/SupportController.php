<?php

namespace App\Http\Controllers\Terriano;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function faq(){
        return view('frontend.pages.terriano.faq');
    }
    public function aboutUs(){
        return view('frontend.pages.terriano.aboutUs');
    }
    public function contactUs(){
        return view('frontend.pages.terriano.contactUs');
    }
    public function order(){
        return view('frontend.pages.terriano.order');
    }

}
