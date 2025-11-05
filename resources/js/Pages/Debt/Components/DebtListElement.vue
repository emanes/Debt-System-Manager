<template>
    <div class="grid grid-cols-12 items-center h-30 w-full rounded bg-gray-200 hover:bg-gray-300 shadow px-6">
        <p class="col-span-1 text-md text-gray-500">{{ debt.partnerName}}</p>
        <p class="col-span-1 text-md text-gray-500">{{ debt.amount}}</p>
        <p class="col-span-1 text-md text-gray-500">{{ debt.customerName }}</p>
        <p class="col-span-3 text-xs text-gray-500">
            external id: <b>{{ debt.externalId }}</b><br>
            Description: <b>{{ debt.description }}</b>
        </p>
        <div class="col-span-1 flex flex-col items-center justify-center text-slate-500">
          <span
              class="inline-block w-3 h-3 rounded-full mb-1"
              :class="statusColor"
          ></span>
                <span class="text-xs text-slate-500">
            {{ daysSinceDue }}g
          </span>
        </div>
        <p class="col-span-1 text-md text-gray-500">
            {{ debt.dueDate }}
        </p>

        <div class="col-span-2 flex flex-row gap-5 items-center justify-end pt-1 text-blue-400">
            <Link :href="`debts/${debt.id}/edit/`">Edit Debt</Link>
        </div>

    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import { computed } from 'vue'


const props = defineProps({
    debt: { type: Object, required: true }
});

const statusColor = computed(() => {
    if (props.debt?.is_paid) return 'bg-green-500';
    const days = daysSinceDue.value;
    const amount = Number(props.debt?.amount || 0);
    if (days >= 60 && amount >= 1000) return 'bg-red-500';
    if (days >= 30) return 'bg-yellow-400';
    return 'bg-green-500';
});

const daysSinceDue = computed(() => {
    const dueRaw = props.debt?.dueDate;
    if (!dueRaw) return 0;
    const today = new Date();
    const due = new Date(dueRaw);
    if (isNaN(due.getTime())) return 0;
    return Math.floor((today - due) / (1000 * 60 * 60 * 24));
});


const deleteDebt = (debt) => {
    if (confirm('Borcu silmek istediğinize emin misiniz?')) {
        axios.post(`/debts/${debt.id}/delete`);
    }
};
</script>
