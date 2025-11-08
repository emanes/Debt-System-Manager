<template>
    <button data-drawer-target="default-sidebar" data-drawer-toggle="default-sidebar" aria-controls="default-sidebar"
        type="button"
        class="inline-flex items-center p-2 mt-2 ml-3 text-sm text-gray-500 rounded-lg sm:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200 dark:text-gray-400 dark:hover:bg-gray-700 dark:focus:ring-gray-600">
        <span class="sr-only">Open sidebar</span>
        <svg class="w-6 h-6" aria-hidden="true" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path clip-rule="evenodd" fill-rule="evenodd"
                d="M2 4.75A.75.75 0 012.75 4h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 4.75zm0 10.5a.75.75 0 01.75-.75h7.5a.75.75 0 010 1.5h-7.5a.75.75 0 01-.75-.75zM2 10a.75.75 0 01.75-.75h14.5a.75.75 0 010 1.5H2.75A.75.75 0 012 10z">
            </path>
        </svg>
    </button>

    <div class="p-4 sm:ml-64">
        <div class="flex flex-col p-4 mt-4 rounded-lg shadow">
            <div class="inline-flex items-center justify-between my-6">
                <h1 class="text-xl font-bold text-slate-500">{{ title }}</h1>
                <Link href="/debts/create">
                <div
                    class="rounded-lg text-white text-center bg-green-500 hover:bg-green-400 transition duration-200 shadow px-3 py-1">
                    Insert new Debt
                </div>
                </Link>
            </div>

            <div class="grid grid-cols-12 items-center justify-center py-2 px-10 rounded-t-xl bg-slate-300">
                <span class="col-span-1 font-semibold text-slate-500">Partner</span>
                <span class="col-span-1 font-semibold text-slate-500">Amount</span>
                <span class="col-span-1 font-semibold text-slate-500">Customer</span>
                <span class="col-span-3 font-semibold text-slate-500">Detail</span>
                <span class="col-span-2 font-semibold text-slate-500">Due Date</span>
                <span class="col-span-2 font-semibold text-slate-500">Last Action</span>
                <span class="col-span-1 font-semibold text-slate-500 flex flex-row justify-end">Status</span>
                <span class="col-span-1 font-semibold text-slate-500 flex flex-row justify-end">Actions</span>
            </div>

            <div class="flex flex-col gap-3 items-center justify-center p-4 rounded-b-xl bg-slate-100 shadow">
                <DebtListElement v-for="debt in debts" :debt="debt" />
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import DebtListElement from '@/Pages/Debt/Components/DebtListElement.vue';

const page = usePage();
const debts = page.props.debts;
const title = page.props.title;
</script>
