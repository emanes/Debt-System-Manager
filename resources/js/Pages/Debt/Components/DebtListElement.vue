<template>
    <div class="grid grid-cols-12 items-center h-30 w-full rounded bg-gray-200 hover:bg-gray-300 shadow px-6">
        <p class="col-span-1 text-md text-gray-500">{{ debt.partnerName}}</p>
        <p class="col-span-1 text-md text-gray-500">{{ debt.amount}}</p>
        <p class="col-span-1 text-md text-gray-500">{{ debt.customerName }}</p>
        <p class="col-span-3 text-md text-gray-500">
            external id: <b>{{ debt.externalId }}</b><br>
            Description: <b>{{ debt.description }}</b>
        </p>
        <p class="col-span-1 text-md text-gray-500">{{ debt.dueDate }}</p>
        <p class="col-span-3 text-md text-gray-500">
            Type: <b>{{ debt.latestActionType }}</b><br>
            Description: <b>{{ debt.latestActionDescription }}</b><br>
            Date: <b>{{ debt.latestActionDate }}</b>
        </p>

        <div class="col-span-2 flex flex-row gap-5 items-center justify-end pt-1 text-blue-400">
            <Link :href="`debts/${debt.id}/create-action/`">New Action</Link>
            |
            <Link :href="`debts/${debt.id}/edit/`">Edit Debt</Link>
        </div>

    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import axios from 'axios';

defineProps({
    debt: Object,
    required: true
});

const deleteDebt = (debt) => {
    if (confirm('Borcu silmek istediğinize emin misiniz?')) {
        axios.post(`/debts/${debt.id}/delete`);
    }
};
</script>
