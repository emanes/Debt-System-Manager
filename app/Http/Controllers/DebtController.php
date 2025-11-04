<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Illuminate\Http\Request;
use Illuminate\Support;

use Carbon\Carbon;
use Illuminate\Support\Facades\Blade;
use function Psy\debug;

class DebtController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try {
            // Get all debts from the database. format each one to include customer name
            $debts = Debt::with(['customer', 'latestAction', 'partner'])->latest()->get()->map(function ($debt) {
                $partner = $debt->partner;
                $latestAction = $debt->latestAction;
                return [
                    'id' => $debt->id,
                    'status' => $debt->is_paid ? 'Paid' : 'Unpaid',
                    'customerId' => $debt->customer_id,
                    'partnerName' => $partner->name ?? '',
                    'customerName' => $debt->customer->first_name . ' ' . $debt->customer->last_name,
                    'description' => $debt->description,
                    'externalId' => $debt->external_id,
                    'amount' => Support\Number::currency($debt->amount,in: 'EUR', locale: 'it' ),
                    'dueDate' => Carbon::parse($debt->due_date)->locale('it')->isoFormat('DD/MM/YYYY'),
                    'isPaid' => $debt->is_paid,
                    'latestActionType' => $latestAction ? $latestAction->type : null,//$debt->latestAction->type,
                    'latestActionDescription' => $latestAction ? $latestAction->description : null,
                    'latestActionDate' => $latestAction ? Carbon::parse($latestAction->action_date)->locale('it')->isoFormat('DD/MM/YYYY') : null,
                ];
            });

            return inertia('Debt/Index', [
                'debts' => $debts
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return inertia('Debt/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Debt $debt)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Debt $debt)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Debt $debt)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Debt $debt)
    {
        //
    }
}
