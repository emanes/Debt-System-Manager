<template>
    <div class="p-4 sm:ml-64">
        <div class="flex flex-col p-6 mt-4 bg-white rounded-lg shadow">

            <h1 class="text-2xl font-bold text-slate-700 mb-6">
                New Action for Debt #{{ debt.id }}
            </h1>

            <!-- SUMMARY -->
            <div class="grid grid-cols-3 gap-6 mb-8">

                <!-- Debt -->
                <div class="p-4 bg-slate-100 rounded-xl shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Debt Info</h2>
                    <p><b>Amount:</b> {{ formattedAmount }}</p>
                    <p><b>Due Date:</b> {{ debt.due_date }}</p>
                    <p><b>Days Overdue:</b> {{ debt.daysOverdue }}</p>
                    <p><b>Status:</b> {{ debt.is_paid ? 'Paid' : 'Unpaid' }}</p>
                </div>

                <!-- Customer -->
                <div class="p-4 bg-slate-100 rounded-xl shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Customer Info</h2>
                    <p><b>Name:</b> {{ debt.customer.first_name }} {{ debt.customer.last_name }}</p>
                    <p><b>Email:</b> {{ debt.customer.email }}</p>
                    <p><b>Phone:</b> {{ debt.customer.phone }}</p>
                    <p><b>Address:</b> {{ debt.customer.address }}</p>
                </div>

                <!-- Partner -->
                <div class="p-4 bg-slate-100 rounded-xl shadow">
                    <h2 class="text-lg font-semibold text-slate-600 mb-3">Partner Info</h2>
                    <p><b>Name:</b> {{ debt.partner.name }}</p>
                    <p><b>Email:</b> {{ debt.partner.mail }}</p>
                    <p><b>Phone:</b> {{ debt.partner.phone }}</p>
                    <p><b>Reference:</b> {{ debt.partner.ref_name }} {{ debt.partner.ref_surname }}</p>
                </div>
            </div>

            <!-- Suggested -->
            <div class="mb-8 p-4 rounded-xl bg-blue-50 border border-blue-200 shadow">
                <h2 class="text-lg font-semibold text-blue-700 mb-2">Suggested Action</h2>
                <p><b>{{ suggestion.action }}</b> – {{ suggestion.reason }}</p>
            </div>

            <!-- CREATE ACTION FORM -->
            <form @submit.prevent="saveAction" class="space-y-6">

                <div class="grid grid-cols-2 gap-4">

                    <div>
                        <label class="block text-sm font-semibold text-slate-600 mb-1">Action Type</label>
                        <select v-model="form.type"
                                class="w-full px-3 py-2 rounded-lg shadow bg-white border border-gray-300">
                            <option value="SEND_REMINDER">SEND_REMINDER</option>
                            <option value="OFFER_PAYMENT_PLAN">OFFER_PAYMENT_PLAN</option>
                            <option value="ESCALATE_LEGAL">ESCALATE_LEGAL</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-600 mb-1">Action Date</label>
                        <input type="date" v-model="form.action_date"
                               class="w-full px-3 py-2 rounded-lg shadow bg-white border border-gray-300" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-600 mb-1">Description</label>
                    <textarea v-model="form.description"
                              class="w-full px-3 py-2 rounded-lg shadow bg-white border border-gray-300 resize-none h-24"></textarea>
                </div>

                <div class="flex justify-end">
                    <button
                        class="px-6 py-2 bg-green-600 text-white rounded-lg shadow hover:bg-green-500 transition">
                        Save Action
                    </button>
                </div>

            </form>

            <!-- ACTIONS HISTORY -->
            <div class="mt-12">
                <h2 class="text-lg font-semibold text-slate-600 mb-4">Previous Actions</h2>

                <div class="overflow-x-auto rounded-lg shadow">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs uppercase bg-gray-200 text-gray-600">
                        <tr>
                            <th class="px-4 py-3">ID</th>
                            <th class="px-4 py-3">Type</th>
                            <th class="px-4 py-3">Description</th>
                            <th class="px-4 py-3">Date</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="a in debt.actions" :key="a.id" class="bg-white border-b hover:bg-gray-50">
                            <td class="px-4 py-2">{{ a.id }}</td>
                            <td class="px-4 py-2">{{ a.type }}</td>
                            <td class="px-4 py-2">{{ a.description }}</td>
                            <td class="px-4 py-2">{{ a.action_date }}</td>
                        </tr>

                        <tr v-if="debt.actions.length === 0">
                            <td colspan="4" class="text-center py-4 text-gray-400">
                                No previous actions
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import { usePage, useForm } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const debt = page.props.debt
const suggestion = page.props.suggestion

const form = useForm({
    debt_id: debt.id,
    type: suggestion.action,
    description: '',
    action_date: new Date().toISOString().slice(0, 10)
})

const formattedAmount = computed(() => {
    return new Intl.NumberFormat('it-IT', {
        style: 'currency',
        currency: 'EUR'
    }).format(debt.amount)
})

const saveAction = () => {
    form.post(`/actions/${debt.id}`)
}
</script>
