<?php

namespace App\Http\Controllers\Terriano;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\OrderMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class SupportController extends Controller
{
    public function faq()
    {
        $jsonFilePath = storage_path('app/json/faq.json');

        if (!file_exists($jsonFilePath)) {
            throw new \Exception("File not found at: " . $jsonFilePath);
        }

        $json = file_get_contents($jsonFilePath);

        $data = json_decode($json, true);

        if (isset($data['sections']) && isset($data['sections']['faq'])) {
            $data['faqData'] = $data['sections']['faq'];
        } else {
            throw new \Exception("Key 'faq' not found in JSON data.");
        }
        return view('frontend.pages.terriano.faq', $data);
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
    public function privacyPolicy() {
        $jsonFilePath = storage_path('app/json/faq.json');

        if (!file_exists($jsonFilePath)) {
            throw new \Exception("File not found at: " . $jsonFilePath);
        }

        $json = file_get_contents($jsonFilePath);

        $data = json_decode($json, true);

        if (isset($data['sections']) && isset($data['sections']['privacy-policy'])) {
            $data['faqData'] = $data['sections']['privacy-policy'];
           
        } else {
            throw new \Exception("Key 'faq' not found in JSON data.");
        }


        return view('frontend.pages.terriano.privacyPolicy', $data);
    }
    public function shippingPolicy() {
        $jsonFilePath = storage_path('app/json/faq.json');

        if (!file_exists($jsonFilePath)) {
            throw new \Exception("File not found at: " . $jsonFilePath);
        }

        $json = file_get_contents($jsonFilePath);

        $data = json_decode($json, true);

        if (isset($data['sections']) && isset($data['sections']['shipping-policy'])) {
            $data['faqData'] = $data['sections']['shipping-policy'];
        } else {
            throw new \Exception("Key 'faq' not found in JSON data.");
        }


        return view('frontend.pages.terriano.shippingPolicy', $data);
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
