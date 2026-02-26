<script setup>
import { onMounted, ref } from "vue";
import { getUsers } from "@/services/users.js";
 

const users = ref(null);

const reloadUsers = async () => {
    try {
        const data = await getUsers();
        users.value = data?.users?.data || [];
    } catch (error) {
        console.error("Error fetching users: ", error);
        users.value = [];
    }
};

onMounted(() => {
    reloadUsers();
});

</script>

<template>

<div class="min-h-screen bg-gray-50 front-sans">


<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div class="flex items-center gap-3">
            <h1 class="text-3xl font-bold text-gray-900">Team Members</h1>
            <span class="text-gray-300 text-2xl hidden sm:inline">|</span>
            <span class="text-lg text-gray-500">Manage Your Team</span>
        </div>
        <RouterLink :to="{name: 'users-create'}"
            class="inline-flex items-center gap-2 bg-gray-900 text-white px-4 py-2 rounded-md hover:bg-ind"
            aria-label="Add new team member"
        >
        <svg class="w-5 h-5" fill="none" stroke="currentColor" view-box="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add Member
        </RouterLink>
    </header>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div
            class="grid grid-cols-2 sm:grid-cols-5 gap-2 sm:gap-4 p-4 
            bg-gray-900 text-xs sm:text-sm font-semibold text-white
            uppercase tracking-wide border-b border-gray-200"
        >
        <div>Member</div>
        <div>Email</div>    
        </div>
    </div>

    <div
    v-for="u in users"
    :key="u.id"
    class="grid grid-cols-2 sm:grid-cols-5 gap-2 sm:gap-4 p-4 items-center
    border-b border-gray-200 hover:bg-gray-50 transition-all duration-200"
    >
    <div class="flex items-center gap-3 col-span-2 sm:col-span-1">
        <div class="w-10 h-10 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
            <span class="text-sm font-medium text-gray-600 uppercase">
                {{ u.name?.[0] ?? '' }}
            </span>
        </div>
        <span class="font-medium text-gray-900 text-sm sm:text-base">{{ u.name }}</span>
    </div>

    <div class="text-gray-600 truncate text-sm sm:text-base">{{ u.email }}</div>

    <div class="hidden md:block text-gray-600 text-sm"></div>

    <div class="flex justify-end gap-2 col-span-2 sm:col-span-1 sm:justify-end mt-2 sm:mt-0">
        <button
            class="p-2 text-gray-600 hover:bg-gray-100 rounded-full focus:outline-none focus:ring-2 focus"
            title="Edit User"
            aria-label="Edit user"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15.232 5.23213.536 3.536m-2.036-1.036a2.5 2.5 0 
                    113.536 3.536L6.5 21.036H3v-3.536L12.732 6.732z"/>
            </svg>
        </button>

        <button
            class="p-2 text-red-600 hover:bg-red-100 rounded-full focus:outline-none focus:ring-2 focus"
            title="Delete User"
            aria-label="Delete user"
        >
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 
                    0116.138 21H7.862a2 2 0
                    01.1.995-1.858L5 7m5 4v6m4-6v6
                    m1-10V4a1 1 0 00-1-1h-4a1 1 
                    0 00-1 1v3M4 7h16"/>
            </svg>
        </button>
    </div>
    </div>
</div>
</div>
</template>