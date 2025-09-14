<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Ticket;

class TicketApiController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'phone'   => 'nullable|string|max:20',
            'email'   => 'nullable|email',
            'subject' => 'required|string|max:255',
            'body'    => 'required|string',
            'files.*' => 'nullable|file|max:2048',
        ]);

        $customer = Customer::firstOrCreate(
            ['phone' => $validated['phone']],
            [
                'name'  => $validated['name'],
                'email' => $validated['email'] ?? null,
            ]
        );

        $ticket = Ticket::create([
            'customer_id' => $customer->id,
            'subject'     => $validated['subject'],
            'message'     => $validated['body'],
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $ticket->addMedia($file)->toMediaCollection('tickets');
            }
        }

        return response()->json([
            'success'   => true,
            'message'   => 'Заявка успешно создана',
            'ticket_id' => $ticket->id,
        ]);
    }
}