@component('mail::message')
    # Action Notification for Customer

    Hello {{ $action->debt->customer->first_name }} {{ $action->debt->customer->last_name }},

    An action has been taken regarding your debt with partner **{{ $action->debt->partner->name }}**.

    **Action Details:**
    - Type: {{ $action->type }}
    - Description: {{ $action->description }}
    - Action Date: {{ \Carbon\Carbon::parse($action->action_date)->format('d/m/Y') }}

    **Debt Details:**
    - External ID: {{ $action->debt->external_id }}
    - Amount: € {{ number_format($action->debt->amount, 2, ',', '.') }}
    - Due Date: {{ \Carbon\Carbon::parse($action->debt->due_date)->format('d/m/Y') }}
    - Status: {{ $action->debt->is_paid ? 'Paid' : 'Unpaid' }}

    @component('mail::button', ['url' => route('debts.edit', $action->debt->id)])
        View Debt
    @endcomponent

    Thanks,
    Emilio Manes - Debt System Manager
@endcomponent
