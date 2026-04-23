<?php

namespace App\Http\Controllers;
use Mail;

use Illuminate\Http\Request;

class ContactController extends Controller
{

    //contact_us form
    function contact_us(){
        return view('contact_us');
    }

    //team
    function team(){
        return view('team');
    }

     //about
     function about(){
        return view('AboutUs');
    }


     //save contact us form
     function savecontact_us(Request $request){

        $data = array(
            'name'=>$request->full_name,
            'email'=>$request->email,
            'subject'=>$request->subject,
            'msg'=>$request->message,
        );

        Mail::send('mail', $data, function($message){
            $message->to('mehdi7jbali@gmail.com', 'Mehdi Ben Jbali')->subject('Contact Us Query');
            $message->from('mehdi7jbali@gmail.com','HotelWebSite');
        });

        return redirect('savecontact-us')->with('success','Mail has been sent.');
       
     }
}