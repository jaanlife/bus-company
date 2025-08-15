<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SupportController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string',
            'email'=>'required|email',
            'message'=>'required|string'
        ]);

        Mail::raw($data['message'], function($message) use ($data){
            $message->to('company@example.com')
                    ->subject('Support message from '.$data['name'])
                    ->from($data['email']);
        });

        return back()->with('success','Message sent successfully!');
    }
}
