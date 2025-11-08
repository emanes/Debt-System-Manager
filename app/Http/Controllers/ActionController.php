<?php

namespace App\Http\Controllers;

use App\Models\Action;
use App\Models\Debt;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Mail\ActionNotificationPartner;
use App\Mail\ActionNotificationCustomer;
use Illuminate\Support\Facades\Mail;

class ActionController extends Controller
{
    public function create(Debt $debt)
    {
        $debt->load([
            'customer',
            'partner',
            'actions' => function ($query) {
                $query->orderByDesc('action_date');
            }
        ]);

        $suggestion = null;
        $daysOverdue = now()->diffInDays($debt->due_date);

        if ($daysOverdue >= 60 && $debt->amount >= 1000) {
            $suggestion = ['action' => 'ESCALATE_LEGAL', 'reason' => 'Debt overdue ≥ 60 days and amount ≥ 1000 EUR'];
        } elseif ($daysOverdue >= 30) {
            $suggestion = ['action' => 'OFFER_PAYMENT_PLAN', 'reason' => 'Debt overdue ≥ 30 days'];
        } else {
            $suggestion = ['action' => 'SEND_REMINDER', 'reason' => 'Debt overdue < 30 days'];
        }

        return Inertia::render('Action/Create', [
            'debt' => $debt,
            'suggestion' => $suggestion,
        ]);
    }

    public function store(Request $request, Debt $debt)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'description' => 'required|string|max:255',
        ]);

        $action = Action::create([
            'debt_id' => $debt->id,
            'customer_id' => $debt->customer_id,
            'type' => $validated['type'],
            'description' => $validated['description'],
            'action_date' => now(),
        ]);

        $action->load('debt.partner', 'debt.customer');

        if ($action->debt->partner && $action->debt->partner->mail) {
            Mail::to($action->debt->partner->mail)
                ->send(new ActionNotificationPartner($action));
        }

        if ($action->debt->customer && $action->debt->customer->email) {
            Mail::to($action->debt->customer->email)
                ->send(new ActionNotificationCustomer($action));
        }

        return redirect()
            ->route('debts.edit', $debt->id)
            ->with('success', 'Action added successfully.');
    }

}
