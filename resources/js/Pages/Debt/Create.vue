<template>
    <div class="p-4 sm:ml-64">
        <div class="flex flex-col p-4 mt-4 rounded-lg shadow">
            <div class="inline-flex items-center justify-between my-6">
                <h1 class="text-xl font-bold text-slate-500">Add Debt</h1>
            </div>

            <form @submit.prevent="createDebt">
                <div class="grid grid-cols-6 gap-5 items-start px-4 py-5 rounded-xl bg-slate-100 shadow">

                    <!-- Customer Select -->
                    <div class="col-span-6 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">Customer</label>
                        <select
                            v-model="form.customer_id"
                            class="rounded-lg shadow px-5 py-2 w-full"
                            required
                        >
                            <option value="">Select Customer</option>
                            <option
                                v-for="c in customers"
                                :key="c.id"
                                :value="c.id"
                            >
                                {{ c.first_name }} {{ c.last_name }}
                            </option>
                        </select>
                    </div>

                    <!-- Partner Select -->
                    <div class="col-span-6 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">Partner</label>
                        <select
                            v-model="form.partner_id"
                            class="rounded-lg shadow px-5 py-2 w-full"
                            required
                        >
                            <option value="">Select Partner</option>
                            <option
                                v-for="p in partners"
                                :key="p.id"
                                :value="p.id"
                            >
                                {{ p.name }}
                            </option>
                        </select>
                    </div>

                    <!-- External ID -->
                    <div class="col-span-6 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">External ID</label>
                        <div class="flex gap-3">
                            <input
                                class="rounded-lg shadow px-5 py-2 w-full"
                                type="text"
                                v-model="form.external_id"
                                placeholder="External ID"
                                required
                            />
                            <button
                                type="button"
                                @click="generateExternalId"
                                class="rounded-lg px-4 py-2 bg-blue-600 hover:bg-blue-500 text-white shadow"
                            >
                                Generate
                            </button>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="col-span-2 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">Amount (€)</label>
                        <input
                            class="rounded-lg shadow px-5 py-2"
                            type="number"
                            min="1"
                            step="any"
                            v-model="form.amount"
                            required
                        />
                    </div>

                    <!-- Due Date -->
                    <div class="col-span-2 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">Due Date</label>
                        <input
                            class="rounded-lg shadow px-5 py-2"
                            type="date"
                            v-model="form.due_date"
                            required
                        />
                    </div>

                    <!-- Is Paid -->
                    <div class="col-span-2 flex flex-col mt-1">
                        <label class="font-medium text-slate-600 mb-1">Is Paid</label>
                        <input
                            id="isPaid"
                            type="checkbox"
                            v-model="form.is_paid"
                            class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2"
                        >
                    </div>

                    <!-- Description -->
                    <div class="col-span-6 flex flex-col">
                        <label class="font-medium text-slate-600 mb-1">Description</label>
                        <textarea
                            class="h-24 rounded-lg shadow px-5 py-2 resize-none"
                            v-model="form.description"
                            required
                        ></textarea>
                    </div>

                </div>

                <div class="flex flex-row justify-end mr-4 mt-6 mb-2">
                    <input
                        class="w-24 hover:cursor-pointer rounded-lg text-lg text-white text-center bg-green-500 hover:bg-green-400 transition duration-100 shadow px-4 py-1"
                        type="submit"
                        value="Submit"
                    />
                </div>
            </form>

        </div>
    </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3'

const customers = usePage().props.customers
const partners = usePage().props.partners

const form = useForm({
    customer_id: '',
    partner_id: '',
    external_id: '',
    description: '',
    amount: null,
    due_date: new Date().toISOString().slice(0, 10),
    is_paid: false
})

const generateExternalId = () => {
    form.external_id = crypto.randomUUID()
}

const createDebt = () => {
    form.post('/debts')
}
</script>
