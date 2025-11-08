<template>
    <div
        class="flex items-center justify-center h-screen bg-fixed bg-center bg-cover bg-[url('https://cdn.vuetifyjs.com/images/parallax/material.jpg')]">
        <div class="text-2xl text-slate-800 rounded-xl h-full w-full">
            <div class="px-6 py-8 m-auto mt-10 bg-white rounded-md shadow-md max-w-lg">
                <h2 class="mb-8 text-2xl text-slate-600 font-bold text-center">Hello</h2>

                <Link href="/login">
                    <h1
                        class="rounded-full text-center text-slate-100 bg-slate-500 hover:bg-slate-600 tracking-tight text-md shadow-md px-4 py-1">
                        Login
                    </h1>
                </Link>
            </div>

        </div>




    </div>
</template>

<script setup lang="ts">
import {Link} from "@inertiajs/vue3";
</script>
