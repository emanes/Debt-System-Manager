<template>
    <aside id="default-sidebar"
           class="fixed top-[100px] left-0 z-40 w-64 h-screen transition-transform
        -translate-x-full sm:translate-x-0"
           aria-label="Sidebar">

        <div class="h-full px-3 py-4 overflow-y-auto bg-gray-50 dark:bg-gray-800">
            <ul class="space-y-2 font-medium">

                <!-- Dashboard -->
                <li>
                    <Link href="/"
                          class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white
                        hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg aria-hidden="true"
                             class="w-6 h-6 text-gray-500 transition duration-75 dark:text-gray-400
                            group-hover:text-gray-900 dark:group-hover:text-white"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path>
                            <path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path>
                        </svg>
                        <span class="ml-3">Dashboard</span>
                    </Link>
                </li>

                <!-- Debts Collapse -->
                <li>
                    <button
                        @click="toggleDebts"
                        type="button"
                        class="flex items-center w-full p-2 text-gray-900 rounded-lg transition duration-75 dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">

                        <svg aria-hidden="true"
                             class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75
                    dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2
                     0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2
                     0 00-2 2v2a2 2 0 002 2h2a2 2
                     0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2
                     0 012-2h2a2 2 0 012 2v2a2 2
                     0 01-2 2h-2a2 2
                     0 01-2-2V5zM11 13a2 2
                     0 012-2h2a2 2 0 012 2v2a2 2
                     0 01-2 2h-2a2 2
                     0 01-2-2v-2z">
                            </path>
                        </svg>

                        <span class="flex-1 ml-3 text-left">Debts</span>

                        <svg
                            :class="{ 'rotate-180': debtsOpen }"
                            class="w-6 h-6 ml-auto transition-transform"
                            fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5.23 7.21a.75.75 0 011.06 0L10 10.92l3.71-3.71a.75.75
                     0 111.06 1.06l-4.24 4.24a.75.75
                     0 01-1.06 0L5.23 8.27a.75.75
                     0 010-1.06z"
                                  clip-rule="evenodd">
                            </path>
                        </svg>
                    </button>

                    <!-- Dropdown items -->
                    <ul v-show="debtsOpen" class="py-2 space-y-2">
                        <li>
                            <Link href="/debts"
                                  class="flex items-center w-full p-2 pl-11 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                                </svg>
                                Open Debts
                            </Link>
                        </li>

                        <li>
                            <Link href="/debts/paid"
                                  class="flex items-center w-full p-2 pl-11 text-gray-900 rounded-lg dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="m4.5 12.75 6 6 9-13.5" />
                                </svg>
                                Solved Debts
                            </Link>
                        </li>

                        <li>
                            <Link href="/debts/create"
                                  class="flex items-center w-full p-2 pl-11 text-gray-900 rounded-lg
                     dark:text-white hover:bg-gray-100 dark:hover:bg-gray-700">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                     stroke-width="1.5" stroke="currentColor" class="w-6 h-6 mr-2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 4.5v15m7.5-7.5h-15" />
                                </svg>
                                Create New Debt
                            </Link>
                        </li>

                    </ul>
                </li>

                <!-- Customers -->
                <li>
                    <Link href="/customers"
                          class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white
                        hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg aria-hidden="true"
                             class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75
                            dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7
                                0 1114 0H3z"
                                  clip-rule="evenodd">
                            </path>
                        </svg>
                        <span class="ml-3">Customers</span>
                    </Link>
                </li>

                <!-- Partners -->
                <li>
                    <a href="/partners"
                       class="flex items-center p-2 text-gray-900 rounded-lg dark:text-white
                        hover:bg-gray-100 dark:hover:bg-gray-700">
                        <svg aria-hidden="true"
                             class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75
                            dark:text-gray-400 group-hover:text-gray-900 dark:group-hover:text-white"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M5 4a3 3 0 00-3 3v6a3 3
                                0 003 3h10a3 3
                                0 003-3V7a3 3
                                0 00-3-3H5zm-1 9v-1h5v2H5a1 1
                                0 01-1-1zm7 1h4a1 1
                                0 001-1v-1h-5v2zm0-4h5V8h-5v2zM9 8H4v2h5V8z"
                                  clip-rule="evenodd">
                            </path>
                        </svg>
                        <span class="ml-3">Partners</span>
                    </a>
                </li>

            </ul>
        </div>
    </aside>
</template>

<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'

const debtsOpen = ref(false)

const toggleDebts = () => {
    debtsOpen.value = !debtsOpen.value
}
</script>
