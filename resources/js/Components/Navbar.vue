<template>
    <nav>
        <div class="fixed w-full flex justify-between items-center h-[100px] px-10 bg-white shadow-lg">
            <Link href="/">
            <h1 class="text-slate-600 font-bold text-xl">Debt System Manager</h1>
            </Link>

            <div v-if="!page.props.user" class="flex flex-row gap-2">
                <Link href="/register">
                <h1
                    class="rounded-full text-slate-600 bg-gray-50 hover:bg-gray-100 tracking-tight text-md shadow-md px-4 py-1">
                    Sign up
                </h1>
                </Link>
                <Link href="/login">
                <h1
                    class="rounded-full text-slate-100 bg-slate-500 hover:bg-slate-600 tracking-tight text-md shadow-md px-4 py-1">
                    Login
                </h1>
                </Link>
            </div>

            <div v-if="page.props.user" class="flex flex-row gap-2">
                <h1
                    class="rounded-full text-slate-600 bg-gray-50 hover:bg-gray-100 cursor-pointer tracking-tight text-md shadow-md px-4 py-1">
                    {{
                        page.props.user.firstName }}
                </h1>
                <Link href="/logout">
                <h1
                    class="rounded-full text-slate-100 bg-slate-500 hover:bg-slate-600 tracking-tight text-md shadow-md px-4 py-1">
                    Log out
                </h1>
                </Link>
            </div>
        </div>
    </nav>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>
