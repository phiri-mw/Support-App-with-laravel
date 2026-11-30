<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class TicketController extends Controller
{
   public function index()
    {
        return view('tickets.home');
    }

    public function view()
    {
        $tickets = Ticket::all();
        return view('tickets.status', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'email'        => 'required|email',
            'phone_number' => 'required|string',
            'my_file'      => 'required|file|max:2048',
        ]);

        $path = $request->file('my_file')->store('uploads', 'public');

        Ticket::create([
            'email'        => $validated['email'],
            'phone_number' => $validated['phone_number'],
            'image_path'   => $path,
        ]);

        return redirect()->route('home')->with('success', 'Ticket created!');
    }
}
