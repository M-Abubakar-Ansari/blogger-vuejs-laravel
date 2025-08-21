
<script setup>
import { ref } from 'vue';
import Input from '@/Widgets/Input.vue';
import Button from '@/Widgets/Button.vue';
import { useAuthStore } from '@/store/accounts';
import axios from 'axios';
import Alert from '@/Widgets/Alert.vue';
import { useRouter } from 'vue-router';

const name = ref('');
const pswd = ref('');
const user_error = ref('');
const pswd_error = ref('');
const alert_box = ref(null);

const store = useAuthStore();
const router = useRouter();

async function login() {
  let show_message = alert_box.value.show_message;

  try {
    const response = await axios.post(`${store.BACKEND}/api/login`, {
      name: name.value,
      password: pswd.value
    });

    if (response.status === 200) {
      show_message('✅ Logged in successfully!', { color: 'green' });

      let acc = response.data.account;
      localStorage.setItem('auth', "true"); // store as string
      localStorage.setItem('username', acc.name);
      localStorage.setItem('email', acc.mail);
      localStorage.setItem('pname', acc.pname);

      router.push('/');
    }
  } catch (error) {
    localStorage.setItem('auth', "false");

    if (error.response && error.response.status === 422) {
      const errors = error.response.data.message;
      if (errors.name) user_error.value = errors.name[0];
      if (errors.password) pswd_error.value = errors.password[0];
    } else {
      show_message(`<strong>Server Error</strong>: ${error.message}`, { color: 'red' });
    }
  }
}
</script>
<template>
  <div class="w-full h-screen bg-amber-200 flex items-center justify-center">
    <form 
      class="w-11/12 sm:w-3/4 max-w-md bg-white p-8 rounded-2xl shadow-lg transition-all duration-300"
      @submit.prevent="login"
    >
      <h1 class="text-3xl font-serif font-bold text-amber-900 mb-6 text-center">
        Login
      </h1>

      <!-- Username -->
      <Input 
        v-model="name" 
        name="user" 
        type="text" 
        placeholder="Username..." 
        label="Username *" 
        @input="user_error = ''"
      />
      <p v-if="user_error" class="text-red-600 text-sm mt-1">{{ user_error }}</p>

      <!-- Password -->
      <Input 
        v-model="pswd" 
        name="pswd" 
        type="password" 
        placeholder="Password..." 
        label="Password *"
        @input="pswd_error = ''"
      />
      <p v-if="pswd_error" class="text-red-600 text-sm mt-1">{{ pswd_error }}</p>

      <!-- Submit -->
      <Button class="w-full mt-4" btn="p" type="submit">
        Log In
      </Button>

      <!-- Signup link -->
      <p class="text-sm mt-4 w-full text-center text-gray-700">
        Don't have an account?
        <a href="/signup" class="text-amber-700 font-semibold hover:underline">
          Sign up
        </a>
        here first.
      </p>
    </form>

    <!-- Alert Widget -->
    <Alert ref="alert_box"></Alert>
  </div>
</template>

