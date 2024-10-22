<?php

namespace App\Http\Controllers\Terriano;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\OrderMail;
use Illuminate\Support\Facades\Mail;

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
    public function orderTemplate(){
        return view('frontend.pages.terriano.orderTemplate');
    }
    public function mail()
{
    $data = [
        'name' => 'John Doe',
        'order_id' => 12345,
        'total' => 250.00
    ];

    Mail::to('recipient@example.com')->send(new OrderMail($data));

    return "Order confirmation email sent!";
}

}
