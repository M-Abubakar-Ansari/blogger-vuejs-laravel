
<script setup>
import { ref, computed, watch } from 'vue';
import Input from '@/Widgets/Input.vue';
import Button from '@/Widgets/Button.vue';
import { useAuthStore } from '@/store/accounts';
import axios from 'axios';
import Alert from '@/Widgets/Alert.vue';
import router from '@/router';

const name = ref('');
const pname = ref('');
const mail = ref('');
const pswd = ref('');
const checked = ref(false);
const alert_box = ref(null);
const strength = ref(0);
const store = useAuthStore();
const user_error = ref('');
const pswd_error = ref('');
const pen_error = ref('');
const mail_error = ref('');

function verifyName(str) {
  const regex = /^[a-zA-Z0-9_-]+$/;
  return regex.test(str);
}

watch(pswd, (newVal) => {
  if (!newVal) {
    strength.value = 0;
    return;
  }

  let score = 0;
  if (newVal.length >= 8) score++;
  if (newVal.length >= 12) score++;
  if (/[a-z]/.test(newVal)) score++;
  if (/[A-Z]/.test(newVal)) score++;
  if (/\d/.test(newVal)) score++;
  if (/[\W_]/.test(newVal)) score++;

  if (score <= 2) strength.value = 1;
  else if (score <= 4) strength.value = 2;
  else strength.value = 3;
});

async function signup() {
  let box = alert_box.value;

  user_error.value = '';
  pen_error.value = '';
  mail_error.value = '';
  pswd_error.value = '';

  if (!checked.value) {
    box.show_message(`<strong>Please accept Privacy Policy to create your account!</strong>`, { color: 'red' });
    return;
  }
  if (!verifyName(name.value)) {
    user_error.value = 'Username can only contain numbers, letters, hyphen, and underscores.';
    return;
  }
  if (strength.value !== 3) {
    pswd_error.value = 'Password is not strong enough!';
    return;
  }
  try {
    const response = await axios.post(`${store.BACKEND}/api/signup`, {
      name: name.value,
      pname: pname.value,
      mail: mail.value,
      password: pswd.value
    });

    if (response.status === 201) {
      box.show_message('Signup Successful!', { color: 'success' });
      localStorage.setItem('auth', true)
      localStorage.setItem('username', name.value)
      localStorage.setItem('email', mail.value)
      localStorage.setItem('pname', pname.value)
      router.push('/')
      window.location.href = '/'
    }
  } catch (error) {
    localStorage.setItem('auth', false)
    if (error.response && error.response.status === 422) {
      const errors = error.response.data.message;
      if (errors.name) user_error.value = errors.name[0];
      if (errors.pname) pen_error.value = errors.pname[0];
      if (errors.mail) mail_error.value = errors.mail[0];
      if (errors.password) pswd_error.value = errors.password[0];
    } else {
      box.show_message(`<strong>Server Error</strong>: ${error.message}`, { color: 'red' });
    }
  }
}
</script>
<template>
  <div class="w-full h-screen flex flex-col md:flex-row">
    
    <div class="hidden md:flex w-1/2 h-screen bg-gradient-to-b from-amber-300 via-yellow-200 to-yellow-50 flex-col items-center justify-center p-8">
      <h1 class="text-5xl font-serif font-bold text-amber-900 mb-4 text-center">
        Create Account
      </h1>
      <p class="text-lg font-serif text-amber-800 text-center max-w-md">
        Step into a world where your words come alive. Begin your literary journey today.
      </p>
      <div class="mt-8 w-24 h-1 bg-amber-700 rounded-full"></div>
    </div>

    <div class="w-full md:w-1/2 h-full bg-amber-200 flex items-center justify-center">
      <form class="w-11/12 sm:w-3/4 max-w-md bg-white p-8 rounded-lg shadow-md" @submit.prevent="signup">
        <h1 class="text-2xl font-serif font-bold text-amber-900 mb-4 text-center block md:hidden">
          Create Account
        </h1>

        <Input v-model="name" name="user" type="text" placeholder="Username..." label="Username *" />
        <p v-if="user_error" class="text-red-600 text-sm">{{ user_error }}</p>

        <Input v-model="pname" name="penn" type="text" placeholder="Penname..." label="Pen Name *" />
        <p v-if="pen_error" class="text-red-600 text-sm">{{ pen_error }}</p>

        <Input v-model="mail" name="mail" type="email" placeholder="Email..." label="Email *" />
        <p v-if="mail_error" class="text-red-600 text-sm">{{ mail_error }}</p>
        
        <div class="mb-4">
          <label for="pswd" class="block text-gray-600 mb-1">Password *</label>
          <div class="relative">
            <input
              v-model="pswd"
              name="pswd"
              type="password"
              placeholder="Password..."
              class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-amber-400"
            />
            <progress
              v-if="pswd && strength > 0"
              :class="['absolute left-0 bottom-0 h-1 w-full rounded-none', strengthClass]"
              max="3"
              :value="strength"
            ></progress>
          </div>
          <p v-if="pswd_error" class="text-red-600 text-sm">{{ pswd_error }}</p>
        </div>
        <div class="flex items-start space-x-2 mt-4 w-full ml-3">
          <input
            v-model="checked"
            id="privacy"
            type="checkbox"
            class="mt-1 w-4 h-4 text-amber-600 border-gray-300 rounded focus:ring-amber-500"
          />
          <label for="privacy" class="text-sm text-gray-700">
            I agree to the
            <a href="/privacy-policy" target="_blank" class="text-amber-700 font-semibold hover:underline">
              Privacy Policy
            </a>
            and
            <a href="/terms" target="_blank" class="text-amber-700 font-semibold hover:underline">
              Terms of Service
            </a>.
          </label>
        </div>

        <Button class="w-full mt-4" btn="p" type="submit">Sign Up</Button>
        <p class="text-sm mt-2 w-full text-center">
          Already have an account? 
          <a href="/login" class="text-amber-700 font-semibold hover:underline">
            Login
          </a>
        </p>
      </form>
    </div>
    <Alert ref="alert_box"></Alert>
  </div>
</template>
