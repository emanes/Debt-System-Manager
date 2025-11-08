<template>
    <div class="p-6 sm:ml-64">
        <h1 class="text-xl font-bold text-slate-700 mb-6">Dashboard</h1>

        <div class="grid grid-cols-12 bg-slate-300 p-4 rounded-t-sm font-semibold text-slate-600">
            <span class="col-span-2">Customer</span>
            <span class="col-span-2">Partner</span>
            <span class="col-span-1">Amount</span>
            <span class="col-span-1">Overdue date</span>
            <span class="col-span-1">Overdue days</span>
            <span class="col-span-3">Suggested Action</span>
            <span class="col-span-2 text-right">Apply</span>
        </div>

        <div class="flex flex-col gap-3 bg-slate-100 p-4 rounded-b-sm shadow">
            <div
                v-for="d in debts"
                :key="d.id"
                class="grid grid-cols-12 items-center bg-white p-4 rounded shadow hover:bg-gray-50 transition"
            >
                <span class="col-span-2 text-slate-700">{{ d.customerName }}</span>
                <span class="col-span-2 text-slate-700">{{ d.partnerName }}</span>
                <span class="col-span-1 text-slate-700">{{ d.amount }}</span>
                <span class="col-span-1 text-slate-700">{{ d.dueDate }}</span>
                <span class="col-span-1 flex items-center gap-2 text-slate-700">
                  <span class="w-3 h-3 rounded-full"
                      :class="{
                          'bg-red-500': d.suggestion.action === 'ESCALATE_LEGAL',
                          'bg-yellow-400': d.suggestion.action === 'OFFER_PAYMENT_PLAN',
                          'bg-green-500': d.suggestion.action === 'SEND_REMINDER',
                    }">
                  </span>{{ d.daysOverdue }} days
                </span>

                <span class="col-span-3 text-slate-700">
                    <b>{{ d.suggestion.action }}</b>
                    <br />
                    <span class="text-xs text-slate-500">{{ d.suggestion.reason }}</span>
                </span>
                <div class="col-span-2 flex flex-row gap-5 items-center justify-end pt-1 text-blue-400">
                    <Link :href="`/actions/${d.id}/create`">Apply</Link>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import {usePage, router, Link} from '@inertiajs/vue3'

const debts = usePage().props.debts

</script>
