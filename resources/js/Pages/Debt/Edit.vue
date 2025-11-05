<template>
    <div class="p-4 sm:ml-64">
        <div class="flex flex-col p-4 mt-4 rounded-lg shadow bg-white">
            <div class="inline-flex items-center justify-between my-6">
                <h1 class="text-xl font-bold text-slate-600 flex items-center gap-3">
                    Edit Debt #{{ form.id }}
                    <span
                        class="inline-block w-4 h-4 rounded-full"
                        :class="statusColor"
                        title="Debt status"
                    ></span>
                    <span class="text-sm text-slate-500">
                        {{ daysSinceDue }} days
                    </span>
                </h1>

            </div>

            <form @submit.prevent="updateDebt" class="space-y-6">
                <!-- Customer Info -->
                <div class="rounded-xl bg-slate-100 p-4 shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Customer Info</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500">First Name</label>
                            <input type="text" v-model="form.customer.first_name" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Last Name</label>
                            <input type="text" v-model="form.customer.last_name" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Email</label>
                            <input type="email" v-model="form.customer.email" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Phone</label>
                            <input type="text" v-model="form.customer.phone" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div class="col-span-2">
                            <label class="block text-sm text-gray-500">Address</label>
                            <textarea v-model="form.customer.address" disabled class="w-full h-20 px-3 py-2 rounded-lg shadow bg-gray-50 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- Partner Info -->
                <div class="rounded-xl bg-slate-100 p-4 shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Partner Info</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500">Name</label>
                            <input type="text" v-model="form.partner.name" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Email</label>
                            <input type="text" v-model="form.partner.mail" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Phone</label>
                            <input type="text" v-model="form.partner.phone" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Reference</label>
                            <input type="text" :value="`${form.partner.ref_name} ${form.partner.ref_surname}`" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50" />
                        </div>
                    </div>
                </div>

                <!-- Debt Editable Fields -->
                <div class="rounded-xl bg-slate-100 p-4 shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Debt Info</h2>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500">Amount</label>
                            <input type="text" :value="formattedAmount" disabled class="w-full px-3 py-2 rounded-lg shadow bg-gray-50 text-right font-semibold" />
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500">Due Date</label>
                            <input type="date" v-model="form.due_date" class="w-full px-3 py-2 rounded-lg shadow" />
                        </div>
                        <div class="flex items-center gap-2 mt-6">
                            <input id="isPaid" type="checkbox" v-model="form.is_paid" class="w-5 h-5 text-blue-600 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                            <label for="isPaid" class="font-medium text-slate-600">Is Paid</label>
                        </div>
                        <div class="col-span-3">
                            <label class="block text-sm text-gray-500">Description</label>
                            <textarea v-model="form.description" class="w-full h-20 px-3 py-2 rounded-lg shadow resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-2 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-400 transition">
                        Update
                    </button>
                </div>
            </form>

            <!-- Actions -->
            <div class="mt-10">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-slate-600">Actions History</h2>
                    <button class="px-4 py-1 text-sm bg-green-500 text-white rounded-lg shadow hover:bg-green-400">
                        New Action
                    </button>
                </div>

                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs uppercase bg-gray-200 text-gray-600">
                        <tr>
                            <th scope="col" class="px-4 py-3">ID</th>
                            <th scope="col" class="px-4 py-3">Type</th>
                            <th scope="col" class="px-4 py-3">Description</th>
                            <th scope="col" class="px-4 py-3">Action Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="action in form.actions" :key="action.id" class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ action.id }}</td>
                            <td class="px-4 py-2">{{ action.type }}</td>
                            <td class="px-4 py-2">{{ action.description }}</td>
                            <td class="px-4 py-2">{{ action.action_date }}</td>
                        </tr>
                        <tr v-if="!form.actions || form.actions.length === 0">
                            <td colspan="4" class="text-center py-4 text-gray-400">No actions found</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const debt = page.props.debt

const form = useForm({
    id: debt.id,
    description: debt.description,
    amount: debt.amount,
    due_date: debt.due_date,
    is_paid: debt.is_paid,
    customer: debt.customer || {},
    partner: debt.partner || {},
    actions: debt.actions || []
})

const formattedAmount = computed(() => {
    if (!form.amount) return ''
    return new Intl.NumberFormat('it-IT', {
        style: 'currency',
        currency: 'EUR'
    }).format(form.amount)
})

const statusColor = computed(() => {
    const today = new Date()
    const due = new Date(form.due_date)
    const diffDays = Math.floor((today - due) / (1000 * 60 * 60 * 24))
    if (diffDays >= 60 && form.amount >= 1000) return 'bg-red-500'
    if (diffDays >= 30) return 'bg-orange-400'
    return 'bg-green-500'
})

const daysSinceDue = computed(() => {
    const today = new Date()
    const due = new Date(form.due_date)
    return Math.floor((today - due) / (1000 * 60 * 60 * 24))
})


const updateDebt = () => {
    form.put(`/debts/${form.id}`)
}
</script>
