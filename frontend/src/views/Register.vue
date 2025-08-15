<template>
  <div
    class="flex min-h-screen items-center justify-center bg-gradient-to-br from-blue-100 via-indigo-50 to-blue-200"
  >
    <AuthCard ariaLabel="Register Card">
      <form
        @submit.prevent="register"
        class="flex flex-col gap-6"
        autocomplete="off"
        aria-labelledby="register-title"
      >
        <h2
          id="register-title"
          class="text-3xl font-extrabold text-center text-gray-900 mb-2 tracking-tight"
        >
          Create your account
        </h2>
        <AuthInput
          id="name"
          label="Name"
          v-model="name"
          type="text"
          required
          placeholder="Your name"
          autocomplete="name"
          :ariaInvalid="!!errorMsg"
        />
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
          placeholder="Create a password"
          autocomplete="new-password"
          :ariaInvalid="!!errorMsg"
        />
        <AuthInput
          id="password_confirmation"
          label="Confirm Password"
          v-model="password_confirmation"
          type="password"
          required
          :minlength="8"
          placeholder="Confirm your password"
          autocomplete="new-password"
          :ariaInvalid="!!errorMsg"
        />
        <AuthError :message="errorMsg" />
        <AuthButton :loading="loading" loadingText="Registering…"
          >Register</AuthButton
        >
        <p class="mt-2 text-center text-sm text-gray-600">
          Already have an account?
          <router-link
            to="/login"
            class="text-blue-700 font-semibold hover:underline transition"
          >
            Login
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

const name = ref("");
const email = ref("");
const password = ref("");
const password_confirmation = ref("");
const errorMsg = ref("");
const loading = ref(false);
const auth = useAuthStore();

const register = async () => {
  errorMsg.value = "";
  if (
    !name.value ||
    !email.value ||
    !password.value ||
    !password_confirmation.value
  ) {
    errorMsg.value = "All fields are required.";
    return;
  }
  if (password.value !== password_confirmation.value) {
    errorMsg.value = "Passwords do not match.";
    return;
  }
  loading.value = true;
  try {
    const response = await auth.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: password_confirmation.value,
    });
    if (response?.id) {
      router.push("/login");
    }
  } catch (e) {
    errorMsg.value = e?.message || "Registration failed.";
  }
  loading.value = false;
};
</script>
