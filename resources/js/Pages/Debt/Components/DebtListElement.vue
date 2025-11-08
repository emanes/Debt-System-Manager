<template>
    <div class="grid grid-cols-12 items-center h-30 w-full rounded bg-gray-200 hover:bg-gray-300 shadow px-6">

        <!-- Partner -->
        <p class="col-span-1 text-md text-gray-500">
            {{ debt.partnerName }}
        </p>

        <!-- Amount -->
        <p class="col-span-1 text-md text-gray-500">
            {{ debt.amount }}
        </p>

        <!-- Customer -->
        <p class="col-span-1 text-xs text-gray-500">
            {{ debt.customerName }}
        </p>

        <!-- Description -->
        <p class="col-span-3 text-xs text-gray-500">
            external id: <b>{{ debt.externalId }}</b><br>
            Description: <b>{{ debt.description }}</b>
        </p>

        <!-- Due Date + Status -->
        <p class="col-span-2 text-xs text-gray-500">
            Due date: <b>{{ debt.dueDate }}</b><br />
            <span
                class="inline-block w-3 h-3 rounded-full align-middle mr-1"
                :class="debt.statusColor"
            ></span>
            <span class="text-xs text-slate-500 align-middle">
            {{ debt.daysSinceDue }} days
        </span>
        </p>

        <!-- Latest Action -->
        <p class="col-span-2 text-xs text-gray-500">
            Type: <b>{{ debt.latestActionType }}</b><br />
            Date : <b>{{ debt.latestActionDate }}</b><br />
        </p>

        <!-- Status -->
        <div class="col-span-1 flex flex-row gap-5 items-center justify-end pt-1 text-xs" :class="debt.paidColor">
            <b>{{ debt.status }}</b>
        </div>

        <!-- Edit -->
        <div class="col-span-1 flex flex-row gap-5 items-center justify-end pt-1 text-blue-400">
            <Link :href="`/debts/${debt.id}/edit`">Edit Debt</Link>
        </div>

    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3'

const props = defineProps({
    debt: { type: Object, required: true }
})
</script>
