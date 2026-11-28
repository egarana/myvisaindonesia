<?php

namespace App\Http\Controllers;

use App\Mail\SendEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\SendEmailRequest;

class InboxController extends Controller
{
    // public function sendMail(SendEmailRequest $request)
    public function sendMail(Request $request)
    {
        $email = new SendEmail($request->all());
        Mail::to('ask@myvisaindonesia.com')->send($email);
        // Mail::to('bimansaegarana@gmail.com')->send($email);
    }

}