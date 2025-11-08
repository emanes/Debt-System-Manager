@component('mail::message')
    # Debt Notification

    Dear Partner {{ $debt->partner->name }},
    To the attention of {{ $debt->partner->ref_name }} {{ $debt->partner->ref_surname }},


    A debt has been created/updated for the customer: {{ $debt->customer->first_name }} {{ $debt->customer->last_name }}.

    Debt Details:
    - External ID: {{ $debt->external_id }}
    - Amount: € {{ number_format($debt->amount, 2, ',', '.') }}
    - Due Date: {{ \Carbon\Carbon::parse($debt->due_date)->format('d/m/Y') }}
    - Description: {{ $debt->description }}
    - Status: {{ $debt->is_paid ? 'Paid' : 'Unpaid' }}

    Thanks,
    Emilio Manes - Debt System Manager
@endcomponent
