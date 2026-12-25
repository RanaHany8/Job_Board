<template>
  <div class="min-h-screen app-bg flex items-center justify-center px-6 py-12">
    
    <div class="w-full max-w-2xl card-ui p-12 md:p-16">
      
      <div class="mb-12 text-center">
        <h1 class="text-5xl md:text-6xl font-[1000] tracking-tighter text-glass">
          Welcome Back
        </h1>

        <p class="mt-5 text-white/50 text-lg leading-relaxed">
          Access premium opportunities and continue your journey.
        </p>
      </div>

      <form @submit.prevent="login" class="space-y-8">
        
        <div class="space-y-3">
          <label class="text-xs font-black uppercase tracking-[0.3em] text-white/40">
            Email Address
          </label>

          <input
            v-model="email"
            type="email"
            placeholder="Enter your email"
            class="field-ui"
          />
        </div>

        <div class="space-y-3">
          <label class="text-xs font-black uppercase tracking-[0.3em] text-white/40">
            Password
          </label>

          <div class="relative">
            <input
              v-model="password"
              :type="showPassword ? 'text' : 'password'"
              placeholder="Enter your password"
              class="field-ui pr-12"
            />
            <button
              type="button"
              @click="showPassword = !showPassword"
              class="absolute right-4 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition"
            >
              <span class="material-symbols-outlined text-2xl">
                {{ showPassword ? 'visibility_off' : 'visibility' }}
              </span>
            </button>
          </div>
        </div>

        <button
          type="submit"
          class="btn-ui btn-primary-ui w-full"
        >
          Login
        </button>

        <p
          v-if="error"
          class="rounded-2xl border border-red-500/20 bg-red-500/10 px-5 py-4 text-sm font-bold text-red-300"
        >
          {{ error }}
        </p>
      </form>

      <div class="mt-10 border-t border-white/10 pt-8 text-center">
        <p class="text-white/40 text-sm">
          Don’t have an account?
        </p>

        <RouterLink
          to="/register"
          class="mt-3 inline-block text-violet-200 font-black tracking-wide hover:text-fuchsia-100 transition"
        >
          Create Account
        </RouterLink>
      </div>

      <section class="mt-9 border-t border-purple-100/10 pt-7" aria-labelledby="demo-accounts-heading">
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
          <h2 id="demo-accounts-heading" class="text-[11px] font-black uppercase tracking-[0.3em] text-fuchsia-200/85">
            Demo Accounts
          </h2>
          <p class="text-xs font-semibold text-purple-100/55">
            Password: <span class="rounded-full bg-white/10 px-2.5 py-1 text-purple-50">Demo@12345</span>
          </p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
          <button
            v-for="account in demoAccounts"
            :key="account.role"
            type="button"
            @click="selectDemoAccount(account)"
            class="group rounded-2xl border border-white/10 bg-white/[0.035] p-4 text-left transition duration-200 hover:-translate-y-0.5 hover:border-white/20 hover:bg-white/[0.07] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-fuchsia-200/70"
          >
            <span :class="account.badgeClass" class="inline-flex rounded-lg border px-2.5 py-1 text-[9px] font-black uppercase tracking-[0.22em]">
              {{ account.role }}
            </span>
            <span class="mt-3 block truncate text-[11px] font-bold text-purple-50/90 group-hover:text-white">
              {{ account.email }}
            </span>
            <span class="mt-1.5 block text-[10px] text-purple-100/45">
              {{ account.description }}
            </span>
          </button>
        </div>
        <p class="mt-3 text-center text-[10px] text-purple-100/40">
          Select an account to fill the login form. Demo users must be available in the backend database.
        </p>
      </section>
    </div>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { useRouter } from "vue-router";
import {http} from "../api/http";

const router = useRouter();

const email = ref("");
const password = ref("");
const showPassword = ref(false);
const error = ref("");

const demoAccounts = [
  {
    role: "Employer",
    email: "employer@jobboard.demo",
    description: "Post jobs & review applicants",
    badgeClass: "border-violet-300/25 bg-violet-400/10 text-violet-200",
  },
  {
    role: "Candidate",
    email: "candidate@jobboard.demo",
    description: "Browse and apply to jobs",
    badgeClass: "border-emerald-300/25 bg-emerald-400/10 text-emerald-200",
  },
  {
    role: "Admin",
    email: "admin@jobboard.demo",
    description: "Manage the job board",
    badgeClass: "border-amber-300/25 bg-amber-400/10 text-amber-200",
  },
];

const selectDemoAccount = (account) => {
  email.value = account.email;
  password.value = "Demo@12345";
  error.value = "";
};

const redirectPathByRole = {
  candidate: "/",
  employer: "/employer/dashboard",
  admin: "/admin/dashboard",
};

const login = async () => {
  error.value = "";

  try {
    const res = await http.post("/login", {
      email: email.value,
      password: password.value,
    });

    localStorage.setItem("token", res.data.token);
    localStorage.setItem("user_role", res.data.user?.role || "");

    const role = res.data.user?.role;
    router.push(redirectPathByRole[role] || "/profile");

  } catch (err) {
    error.value =
      err.response?.data?.message || "Login failed";
  }
};
</script>