<template>
  <div
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-100 via-indigo-50 to-blue-200"
  >
    <AuthCard ariaLabel="Login Card">
      <form
        @submit.prevent="login"
        class="flex flex-col gap-6"
        autocomplete="off"
        aria-labelledby="login-title"
      >
        <h2
          id="login-title"
          class="text-3xl font-extrabold text-center text-gray-900 mb-2 tracking-tight"
        >
          Sign in to your account
        </h2>
        <AuthInput
          id="email"
          label="Email"
          v-model="email"
          type="email"
          required
          placeholder="you@email.com"
          autocomplete="username"
          :ariaInvalid="!!errorMsg"
        />
        <AuthInput
          id="password"
          label="Password"
          v-model="password"
          type="password"
          required
          :minlength="8"
          placeholder="Your password"
          autocomplete="current-password"
          :ariaInvalid="!!errorMsg"
        />
        <AuthError :message="errorMsg" />
        <AuthButton :loading="loading" loadingText="Logging in…"
          >Login</AuthButton
        >
        <p class="mt-2 text-center text-sm text-gray-600">
          Don't have an account?
          <router-link
            to="/register"
            class="text-blue-700 font-semibold hover:underline transition"
          >
            Register
          </router-link>
        </p>
      </form>
    </AuthCard>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "../stores/authStore";
import AuthCard from "../components/auth/AuthCard.vue";
import AuthInput from "../components/auth/AuthInput.vue";
import AuthButton from "../components/auth/AuthButton.vue";
import AuthError from "../components/auth/AuthError.vue";

const router = useRouter();

const email = ref("");
const password = ref("");
const errorMsg = ref("");
const loading = ref(false);
const auth = useAuthStore();

const login = async () => {
  errorMsg.value = "";
  if (!email.value || !password.value) {
    errorMsg.value = "All fields are required.";
    return;
  }
  loading.value = true;
  try {
    const user = await auth.login({
      email: email.value,
      password: password.value,
    });
    console.log(user);
    if (user?.id) {
      router.push("/dashboard");
    }
  } catch (e) {
    errorMsg.value = e?.message || "Login failed.";
  }
  loading.value = false;
};
</script>
