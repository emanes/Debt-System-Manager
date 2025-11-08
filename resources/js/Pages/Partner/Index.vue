<template>
    <div class="p-6 sm:ml-64">
        <h1 class="text-2xl font-bold text-slate-700 mb-6">Partners</h1>

        <!-- Header -->
        <div class="grid grid-cols-12 bg-slate-300 p-4 rounded-t-xl font-semibold text-slate-600">
            <span class="col-span-3">Name</span>
            <span class="col-span-3">Email</span>
            <span class="col-span-2">Phone</span>
            <span class="col-span-2">Reference</span>
            <span class="col-span-2 text-right">Actions</span>
        </div>

        <!-- Body -->
        <div class="flex flex-col gap-3 bg-slate-100 p-4 rounded-b-xl shadow">
            <div
                v-for="p in partners"
                :key="p.id"
                class="grid grid-cols-12 items-center bg-white p-4 rounded shadow hover:bg-gray-50 transition"
            >
                <span class="col-span-3 text-slate-700">{{ p.name }}</span>

                <span class="col-span-3 text-slate-700">{{ p.mail }}</span>

                <span class="col-span-2 text-slate-700">{{ p.phone }}</span>

                <span class="col-span-2 text-slate-700">
                    {{ p.ref_name }} {{ p.ref_surname }}
                </span>

                <span class="col-span-2 flex justify-end text-blue-500">
                    <span class="opacity-40 italic">No actions</span>
                </span>
            </div>
        </div>
    </div>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'

const partners = usePage().props.partners
</script>
