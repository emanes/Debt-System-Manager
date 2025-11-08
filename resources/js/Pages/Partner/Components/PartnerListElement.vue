<template>
    <div class="grid grid-cols-5 items-center h-12 w-full rounded bg-gray-200 hover:bg-gray-300 shadow px-6">
        <p class="col-span-2 text-md text-gray-500">{{ customer.firstName + ' ' + customer.lastName }}</p>
        <p class="col-span-2 text-md text-gray-500">{{ customer.id }}</p>
        <div class="col-span-1 flex flex-row gap-5 items-center justify-end pt-1">
            <Link :href="`customers/${customer.id}/edit`">
                <div class="inline-flex gap-1 items-center text-orange-400 hover:underline">
                    <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M17.067 2.272a3.568 3.568 0 0 1 3.888 5.818l-.518.518-5.045-5.045.518-.518a3.568 3.568 0 0 1 1.157-.773ZM13.977 4.977 3.655 15.3a1 1 0 0 0-.258.444l-1.362 4.993a1 1 0 0 0 1.228 1.228l4.993-1.362a1 1 0 0 0 .444-.258l10.323-10.322-5.046-5.046Z" />
                    </svg>
                    <p class="font-semibold">Edit</p>
                </div>
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';

defineProps({
    customer: Object,
    required: true
});

const deleteCustomer = (id) => {
    if (confirm('Müşteriyi silmek istediğinize emin misiniz?')) {
        router.delete(`/customers/${id}`);
    }
};
</script>
