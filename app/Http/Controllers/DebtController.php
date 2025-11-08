<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Illuminate\Http\Request;
use Illuminate\Support;
use Illuminate\Support\Facades\Mail;
use App\Mail\DebtNotification;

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
            $debts = Debt::with(['customer', 'latestAction', 'partner'])
                ->latest()
                ->where('is_paid', false)
                ->get()
                ->map(function ($debt) {
                    $partner = $debt->partner;
                    $latestAction = $debt->latestAction;

                    $due = Carbon::parse($debt->due_date)->startOfDay();
                    $today = Carbon::now()->startOfDay();
                    $signedDiff = $today->diffInDays($due, false);
                    $daysSinceDue = $signedDiff <= 0 ? abs($signedDiff) : 0;

                    // raw numeric amount (per controlli)
                    $amountRaw = (float) $debt->amount;

                    $statusColor = 'bg-green-500';
                    if ($daysSinceDue >= 60 && $amountRaw >= 1000) {
                        $statusColor = 'bg-red-500';
                    } elseif ($daysSinceDue >= 30) {
                        $statusColor = 'bg-yellow-400';
                    } else {
                        $statusColor = 'bg-green-500';
                    }

                    $paidColor = $debt->is_paid === true ? 'text-green-700' : 'text-red-500';

                    return [
                        'id' => $debt->id,
                        'status' => $debt->is_paid ? 'Paid' : 'Unpaid',
                        'paidColor' => $paidColor,
                        'is_paid' => $debt->is_paid,
                        'isPaid' => $debt->is_paid,
                        'customerId' => $debt->customer_id,
                        'partnerName' => $partner->name ?? '',
                        'customerName' => $debt->customer->first_name . ' ' . $debt->customer->last_name,
                        'description' => $debt->description,
                        'externalId' => $debt->external_id,
                        'amount' => Support\Number::currency($debt->amount, in: 'EUR', locale: 'it'),
                        'amountRaw' => $amountRaw,
                        'dueDate' => Carbon::parse($debt->due_date)->locale('it')->isoFormat('DD/MM/YYYY'),
                        'daysSinceDue' => $daysSinceDue,
                        'statusColor' => $statusColor,
                        'latestActionType' => $latestAction ? $latestAction->type : null,
                        'latestActionDescription' => $latestAction ? $latestAction->description : null,
                        'latestActionDate' => $latestAction ? Carbon::parse($latestAction->action_date)->locale('it')->isoFormat('DD/MM/YYYY') : null,
                    ];
                });

            //dd($debts);

            return inertia('Debt/Index', [
                'debts' => $debts,
                'title' => 'Unsolved Debts',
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
        $customers = \App\Models\Customer::select('id', 'first_name', 'last_name')->orderBy('first_name')->get();
        $partners = \App\Models\Partner::select('id', 'name')->orderBy('name')->get();

        return inertia('Debt/Create', [
            'customers' => $customers,
            'partners' => $partners
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'partner_id' => 'required|exists:partners,id',
            'external_id' => 'required|unique:debts,external_id',
            'description' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'due_date' => 'required|date',
            'is_paid' => 'boolean'
        ]);

        $debt = Debt::create($validated);

        $debt->load('partner', 'customer');

        Mail::to($debt->partner->mail)->send(new \App\Mail\DebtNotification($debt));

        return redirect()
            ->route('debts.index')
            ->with('success', 'Debt created successfully.');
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
        try {
            $debtEdit = Debt::with([
                'customer',
                'partner',
                'actions' => function ($query) {
                    $query->orderByDesc('action_date');
                }
            ])->where('id', $debt->id)->first()->toArray();

            return inertia('Debt/Edit', [
                'debt' => $debtEdit
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Debt $debt)
    {
        try {
            $validated = $request->validate([
                'is_paid' => 'required|boolean',
                'description' => 'nullable|string|max:1000',
            ]);

            $debt->update($validated);

            Mail::to($debt->partner->mail)->send(new \App\Mail\DebtNotification($debt));

            return redirect()
                ->route('debts.edit', $debt->id)
                ->with('success', 'Debt updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function paid()
    {
        $debts = Debt::with(['customer', 'partner', 'latestAction'])
            ->where('is_paid', true)
            ->latest()
            ->get()
            ->map(function ($debt) {
                $partner = $debt->partner;
                $latestAction = $debt->latestAction;

                $due = \Carbon\Carbon::parse($debt->due_date)->startOfDay();
                $today = \Carbon\Carbon::now()->startOfDay();
                $signedDiff = $today->diffInDays($due, false);
                $daysSinceDue = $signedDiff <= 0 ? abs($signedDiff) : 0;

                $amountRaw = (float) $debt->amount;

                $statusColor = 'bg-green-500';
                if ($daysSinceDue >= 60 && $amountRaw >= 1000) {
                    $statusColor = 'bg-red-500';
                } elseif ($daysSinceDue >= 30) {
                    $statusColor = 'bg-orange-500';
                }

                $paidColor = $debt->is_paid === true ? 'text-green-700' : 'text-red-700';

                return [
                    'id' => $debt->id,
                    'status' => $debt->is_paid ? 'Paid' : 'Unpaid',
                    'paidColor' => $paidColor,
                    'is_paid' => $debt->is_paid,
                    'customerId' => $debt->customer_id,
                    'partnerName' => $partner->name ?? '',
                    'customerName' => $debt->customer->first_name . ' ' . $debt->customer->last_name,
                    'description' => $debt->description,
                    'externalId' => $debt->external_id,
                    'amount' => Support\Number::currency($debt->amount, in: 'EUR', locale: 'it'),
                    'amountRaw' => $amountRaw,
                    'dueDate' => \Carbon\Carbon::parse($debt->due_date)->locale('it')->isoFormat('DD/MM/YYYY'),
                    'daysSinceDue' => $daysSinceDue,
                    'statusColor' => $statusColor,
                    'latestActionType' => $latestAction ? $latestAction->type : null,
                    'latestActionDescription' => $latestAction ? $latestAction->description : null,
                    'latestActionDate' => $latestAction ? \Carbon\Carbon::parse($latestAction->action_date)->locale('it')->isoFormat('DD/MM/YYYY') : null,
                ];
            });


        return inertia('Debt/Index', [
            'debts' => $debts,
            'title' => 'Solved Debts',
        ]);
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Debt $debt)
    {
        //
    }
}
