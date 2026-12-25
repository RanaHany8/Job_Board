<script setup>
import { computed, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { http } from "./api/http";

const route = useRoute();
const router = useRouter();

const token = ref(localStorage.getItem("token"));
const currentUser = ref(null);

const isAuthPage = computed(() => ["/login", "/register"].includes(route.path));
const isAuthenticated = computed(() => Boolean(token.value));

const imageUrl = (path) => {
  if (!path) return "";
  const apiBase = import.meta.env.VITE_API_BASE_URL || "http://127.0.0.1:8001/api";
  const backendBase = apiBase.replace(/\/api\/?$/, "");
  return `${backendBase}/storage/${path}`;
};

const syncAuthState = () => {
  token.value = localStorage.getItem("token");
};

const loadCurrentUser = async () => {
  if (!isAuthenticated.value) {
    currentUser.value = null;
    return;
  }
  try {
    const res = await http.get("/profile");
    currentUser.value = res.data.user;
    localStorage.setItem("user_role", res.data.user?.role || "");
  } catch (error) {
    localStorage.removeItem("token");
    localStorage.removeItem("user_role");
    token.value = null;
    currentUser.value = null;
    if (!isAuthPage.value) router.push("/login");
  }
};

const logout = async () => {
  try {
    await http.post("/logout");
  } catch (error) {
    // Silent catch
  } finally {
    localStorage.removeItem("token");
    localStorage.removeItem("user_role");
    token.value = null;
    currentUser.value = null;
    router.push("/login");
  }
};

watch(() => route.fullPath, async () => {
  syncAuthState();
  await loadCurrentUser();
}, { immediate: true });
</script>

<template>
  <div class="min-h-screen relative font-['Plus_Jakarta_Sans'] selection:bg-fuchsia-300/30 text-slate-100">
    
    <!-- Background Elements -->
    <div class="fixed inset-0 z-[-1] overflow-hidden bg-[#100b1b]">
      <img 
        src="/career-search-illustration.svg" 
        class="w-full h-full object-cover object-center scale-105 opacity-35"
        alt=""
      />
      <div class="absolute inset-0 bg-gradient-to-b from-[#100b1b]/75 via-[#171027]/80 to-[#100b1b]/95"></div>
      <div class="absolute inset-0 bg-[radial-gradient(circle_at_84%_12%,rgba(192,132,252,0.14),transparent_36%),radial-gradient(circle_at_8%_84%,rgba(236,72,153,0.08),transparent_38%)]"></div>
    </div>

    <!-- Header -->
    <header class="sticky top-0 z-50 border-b border-white/[0.08] bg-slate-950/55 backdrop-blur-2xl shadow-[0_12px_40px_rgba(2,6,23,0.18)]">
      <div class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 h-20 md:h-24 flex items-center justify-between">
        
        <RouterLink :to="isAuthenticated && currentUser?.role === 'employer' ? '/employer/dashboard' : (isAuthenticated && currentUser?.role === 'admin' ? '/admin/dashboard' : '/')" class="flex items-center gap-3 sm:gap-4">
          <div class="w-11 h-11 sm:w-14 sm:h-14 bg-gradient-to-br from-violet-400 to-fuchsia-700 rounded-2xl flex items-center justify-center border border-white/20 shadow-lg shadow-purple-950/40">
            <span class="text-white font-black text-lg sm:text-2xl">JB</span>
          </div>
          <h1 class="text-xl sm:text-3xl font-black text-white tracking-tighter">JOB<span class="text-fuchsia-200">BOARD</span></h1>
        </RouterLink>

        <nav v-if="isAuthenticated && currentUser" class="hidden lg:flex items-center gap-1 bg-black/20 p-1.5 rounded-2xl border border-white/5 backdrop-blur-2xl">
          <!-- Candidate Navigation -->
          <template v-if="currentUser?.role === 'candidate'">
            <RouterLink to="/" exact-active-class="nav-active" class="px-6 py-2.5 rounded-xl text-sm font-black text-white/75 hover:text-white hover:bg-white/10 transition-all duration-300">
              Explore
            </RouterLink>
            <RouterLink to="/applications" active-class="nav-active" class="px-6 py-2.5 rounded-xl text-sm font-black text-white/75 hover:text-white hover:bg-white/10 transition-all duration-300">
              My Applications
            </RouterLink>
          </template>
          
          <!-- Employer Navigation -->
          <template v-if="currentUser?.role === 'employer'">
            <RouterLink to="/employer/dashboard" active-class="nav-active" class="px-6 py-2.5 rounded-xl text-sm font-black text-white/75 hover:text-white hover:bg-white/10 transition-all duration-300">
              Dashboard
            </RouterLink>
            <RouterLink to="/employer/applications" active-class="nav-active" class="px-6 py-2.5 rounded-xl text-sm font-black text-white/75 hover:text-white hover:bg-white/10 transition-all duration-300">
              Applications
            </RouterLink>
          </template>

          <!-- Admin Navigation -->
          <template v-if="currentUser?.role === 'admin'">
            <RouterLink to="/admin/dashboard" active-class="nav-active" class="px-6 py-2.5 rounded-xl text-sm font-black text-white/75 hover:text-white hover:bg-white/10 transition-all duration-300">
              Dashboard
            </RouterLink>
          </template>
        </nav>

        <!-- Actions -->
        <div class="flex items-center gap-4">
          <RouterLink v-if="isAuthenticated && currentUser" to="/profile" class="hidden md:flex items-center gap-3 rounded-2xl border border-white/10 bg-black/30 px-4 py-2 backdrop-blur-2xl">
            <div class="w-10 h-10 rounded-xl overflow-hidden bg-white/10 flex items-center justify-center text-sm font-black text-white">
              <img v-if="currentUser.image" :src="imageUrl(currentUser.image)" class="w-full h-full object-cover" alt="Profile" />
              <span v-else>{{ currentUser?.name?.[0] || "U" }}</span>
            </div>
            <span class="text-sm font-bold text-white/90">{{ currentUser.name }}</span>
          </RouterLink>

          <button v-if="isAuthenticated" @click="logout" class="hidden md:block text-sm font-bold text-slate-400 hover:text-white transition-all hover:tracking-widest uppercase">
            Logout
          </button>

          <button v-if="isAuthenticated" @click="logout" class="md:hidden w-10 h-10 rounded-xl border border-white/10 bg-white/5 text-white/70 hover:text-white hover:bg-white/10 flex items-center justify-center" title="Logout">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 17l5-5-5-5M15 12H3"/><path d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4"/></svg>
          </button>

          <RouterLink v-if="isAuthenticated && currentUser?.role === 'employer'" to="/employer/jobs/create" class="relative px-4 sm:px-6 py-3 rounded-xl sm:rounded-2xl bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:from-violet-500 hover:to-fuchsia-500 transition-all hover:scale-[1.03] active:scale-95 shadow-[0_12px_30px_-8px_rgba(147,51,234,0.45)]">
            <span class="text-white font-black text-xs sm:text-sm tracking-wide uppercase whitespace-nowrap">Post Job</span>
          </RouterLink>
        </div>
      </div>
    </header>

    <main class="relative z-10 max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 lg:py-16">
      <RouterView />
    </main>

    <footer class="relative z-10 py-20 border-t border-white/[0.05] bg-slate-950/90 backdrop-blur-xl">
      <div class="max-w-7xl mx-auto px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-20">
          <div class="col-span-1 md:col-span-2">
            <div class="flex items-center gap-3 mb-6">
              <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-fuchsia-600 rounded-xl flex items-center justify-center font-black text-sm text-white">JB</div>
              <h3 class="text-xl font-black text-white tracking-tighter uppercase">JobBoard</h3>
            </div>
            <p class="text-slate-400 text-sm leading-relaxed font-medium max-w-sm">
              The world's leading platform for tech recruitment. We connect the next generation of innovators with industry-leading companies worldwide.
            </p>
          </div>

          <div v-for="col in [{ title: 'Platform', links: ['Browse Jobs', 'Companies', 'Pricing', 'API'] }, { title: 'Support', links: ['Help Center', 'Privacy', 'Terms', 'Security'] }]" :key="col.title">
            <h4 class="text-white font-bold text-xs uppercase tracking-[0.3em] mb-8">{{ col.title }}</h4>
            <ul class="space-y-4">
              <li v-for="item in col.links" :key="item">
                <a href="#" class="text-slate-400 hover:text-fuchsia-200 text-sm font-bold transition-all duration-300">{{ item }}</a>
              </li>
            </ul>
          </div>
        </div>

        <div class="pt-10 border-t border-white/[0.03] flex flex-col md:flex-row justify-between items-center gap-6">
          <span class="text-[10px] font-black text-slate-600 tracking-[0.2em] uppercase">
            © 2026 JOBBOARD PROJECT — ALL RIGHTS RESERVED
          </span>
          <div class="flex gap-8">
            <a href="#" class="text-[10px] font-black text-slate-400 hover:text-fuchsia-200 transition-colors tracking-widest">GITHUB</a>
            <a href="#" class="text-[10px] font-black text-slate-400 hover:text-fuchsia-200 transition-colors tracking-widest">LINKEDIN</a>
            <a href="#" class="text-[10px] font-black text-slate-400 hover:text-fuchsia-200 transition-colors tracking-widest">TWITTER</a>
          </div>
        </div>
      </div>
    </footer>
  </div>
</template>
