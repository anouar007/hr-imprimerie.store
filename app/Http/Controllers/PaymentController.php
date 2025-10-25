<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Payment;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class PaymentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']); // Adjust middleware as needed
    }

    /**
     * Display a listing of the resource for a specific client.
     */
    public function index(Client $client) // Route Model Binding
    {
        // This could be an AJAX endpoint for a DataTable on the client's detail page
        // Or a full page view
        if (request()->ajax()) {
             $payments = $client->payments()->with('creator')->select('payments.*');
             return DataTables::of($payments)->make(true);
        }

        // If not AJAX, show a full page (less common for nested resources like this)
        // return view('payments.index', compact('client'));
        abort(404); // Or redirect if accessed directly
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Client $client)
    {
        // Return modal content or redirect
        // return response()->json(['client_id' => $client->id, 'methods' => [...]]);
        return view('payments.create', compact('client')); // Or handle via AJAX
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Client $client)
    {
        $validatedData = $request->validate([
            'amount' => 'required|numeric|min:0.01|max:999999999999.99',
            'method' => 'required|string|in:cash,bank_transfer,credit_card', // Define allowed methods
            'note' => 'nullable|string|max:1000',
            'payment_date' => 'required|date|before_or_equal:today',
        ]);

        // Ensure amount doesn't exceed current_credit if applicable
        // if ($validatedData['amount'] > $client->current_credit) {
        //     return response()->json(['success' => false, 'message' => 'Payment amount exceeds current credit.'], 422);
        // }

        $payment = new Payment($validatedData);
        $payment->client_id = $client->id;
        $payment->created_by = auth()->id();
        $payment->save();

        // --- Update Client Financials ---
        // This is crucial logic
        // $client->current_credit -= $validatedData['amount'];
        // if ($client->current_credit < 0) $client->current_credit = 0; // Prevent negative
        // $client->save();
        // Consider using database transactions or model events/observers for this.

        return response()->json(['success' => true, 'message' => 'Payment recorded successfully!', 'payment' => $payment]);
    }

    // Note: Editing/deleting payments is complex as it affects financial history.
    // It's often better to add "adjustment" records rather than modify/delete originals.
    // public function edit(Payment $payment) { ... }
    // public function update(Request $request, Payment $payment) { ... }
    // public function destroy(Payment $payment) { ... }
}