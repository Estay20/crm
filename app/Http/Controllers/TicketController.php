<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Customer;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with('customer')->get();
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        $customers = Customer::all();
        return view('tickets.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'message'     => 'nullable|string',
            'customer_id' => 'required|exists:customers,id',
        ]);

        Ticket::create([
            'customer_id' => $request->customer_id,
            'subject'     => $request->subject,
            'message'     => $request->message,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Заявка создана');
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('customer');
        return view('tickets.show', compact('ticket'));
    }

    public function edit(Ticket $ticket)
    {
        $customers = Customer::all();
        return view('tickets.edit', compact('ticket', 'customers'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        $request->validate([
            'subject'     => 'required|string|max:255',
            'message'     => 'nullable|string',
            'customer_id' => 'required|exists:customers,id',
        ]);

        $ticket->update([
            'customer_id' => $request->customer_id,
            'subject'     => $request->subject,
            'message'     => $request->message,
        ]);

        return redirect()->route('tickets.index')->with('success', 'Заявка обновлена');
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('tickets.index')->with('success', 'Заявка удалена');
    }
}