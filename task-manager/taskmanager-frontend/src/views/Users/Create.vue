<script setup>

import {reactive} from "vue";
import {storeUser} from "@/services/users.js";
import router from "@/router/index.js";

const form = reactive({
    name: '',
    email: '',
    password: '',
})


const submit = async () => {
    try {
        const res = await storeUser(form);

        if(res) {
                router.push({ name:'users'});
                return;
            
        }
    } catch (err) {
        console.log(err);
        alert('err');
    } 
};
</script>

<template>

<form @submit.prevent="submit" class="max-w-sm mx-auto ">
    <p class="text-5xl mb-5">Login</p>
    
  <div class="mb-5">
    <label for="name" class="block mb-2.5 text-sm font-medium text-heading">Your name</label>
    <input type="text" v-model="form.name" id="name" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="name@flowbite.com" required />
  </div>
  <div class="mb-5">
    <label for="email" class="block mb-2.5 text-sm font-medium text-heading">Your email</label>
    <input type="email" v-model="form.email" id="email" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="name@flowbite.com" required />
  </div>
  <div class="mb-5">
    <label for="password" class="block mb-2.5 text-sm font-medium text-heading">Your password</label>
    <input type="password" v-model="form.password"   id="password" class="bg-neutral-secondary-medium border border-default-medium text-heading text-sm rounded-base focus:ring-brand focus:border-brand block w-full px-3 py-2.5 shadow-xs placeholder:text-body" placeholder="••••••••" required />
  </div>
  <button type="submit" class=" px-4 py-2 bg-indigo-600 text-white font-semibold rounded-lg shadow-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-opacity-75 transition duration-150 ease-in-out">Submit</button>
</form>

</template>