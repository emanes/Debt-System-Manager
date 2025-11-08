<?php

namespace App\Http\Controllers;

use App\Models\Debt;
use Carbon\Carbon;
use Illuminate\Http\Request;
use function Psy\debug;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            $debts = Debt::with(['actions', 'customer', 'partner'])
                ->where('is_paid', false)   // OPEN debts only
                ->get()
                ->map(function ($debt) {

                    $due = Carbon::parse($debt->due_date)->startOfDay();
                    $today = Carbon::now()->startOfDay();
                    $diffSigned = $today->diffInDays($due, false);
                    $daysOverdue = $diffSigned <= 0 ? abs($diffSigned) : 0;

                    $amount = (float) $debt->amount;

                    $status = $debt->is_paid ? 'RESOLVED' : 'OPEN';

                    if ($daysOverdue >= 60 && $amount >= 1000) {
                        $suggestedAction = 'ESCALATE_LEGAL';
                        $reason = "Debt overdue ≥ 60 days and amount ≥ 1000 EUR.";
                    } elseif ($daysOverdue >= 30) {
                        $suggestedAction = 'OFFER_PAYMENT_PLAN';
                        $reason = "Debt overdue ≥ 30 days.";
                    } else {
                        $suggestedAction = 'SEND_REMINDER';
                        $reason = "Debt overdue but below escalation thresholds.";
                    }

                    $lastAction = $debt->actions()->latest()->first();

                    return [
                        'id' => $debt->id,
                        'externalId' => $debt->external_id,
                        'customerName' => $debt->customer->first_name . ' ' . $debt->customer->last_name,
                        'partnerName' => $debt->partner->name ?? null,
                        'amount' => number_format($amount, 2, ',', '.') . ' €',
                        'amountRaw' => $amount,
                        'daysOverdue' => $daysOverdue,
                        'dueDate' => $debt->due_date,
                        'status' => $status,
                        'lastAction' => $lastAction ? $lastAction->type : null,
                        'lastActionAt' => $lastAction ? $lastAction->action_date : null,

                        // Suggestions
                        'suggestion' => [
                            'action' => $suggestedAction,
                            'reason' => $reason,
                        ]
                    ];
                });

            return inertia('User/Dashboard', [
                'debts' => $debts
            ]);

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
