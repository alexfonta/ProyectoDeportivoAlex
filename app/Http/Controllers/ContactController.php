<?php

/**
 * @author Alex Fonta
 * @version 1.0
 */

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact.index');
    }

    public function store(ContactRequest $request)
    {
        $contact = new Contact();
        $contact->name = $request->name;
        $contact->email = $request->email;
        $contact->message = $request->message;
        $contact->save();

        return redirect()->route('contact.index')->with('success', '¡Mensaje enviado correctamente!');
    }

    public function list()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        return view('contact.list', compact('contacts'));
    }
}
