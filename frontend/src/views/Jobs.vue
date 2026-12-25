<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { Motion } from "@motionone/vue"
import CategoryList from '../components/CategoryList.vue'
import FiltersPanel from '../components/FiltersPanel.vue'
import SearchBar from '../components/SearchBar.vue'
import { fetchCategories, fetchJobs } from '../api/jobs'

const route = useRoute()
const router = useRouter()

const categories = ref([])
const jobsResponse = ref(null)
const loading = ref(false)
const error = ref('')

const filters = ref({
  search: '',
  category_id: '',
  location: '',
  work_type: '',
  experience_level: '',
  salary_min: '',
  salary_max: '',
  date_posted: '',
  sort: 'newest',
})

const jobs = computed(() => jobsResponse.value?.data ?? [])
const meta = computed(() => jobsResponse.value?.meta ?? null)

function syncLocalFromQuery(query) {
  filters.value = {
    search: query.search ? String(query.search) : (query.q ? String(query.q) : ''),
    category_id: query.category_id ? String(query.category_id) : '',
    location: query.location ? String(query.location) : '',
    work_type: query.work_type ? String(query.work_type) : '',
    experience_level: query.experience_level ? String(query.experience_level) : '',
    salary_min: query.salary_min ? String(query.salary_min) : '',
    salary_max: query.salary_max ? String(query.salary_max) : '',
    date_posted: query.date_posted ? String(query.date_posted) : '',
    sort: query.sort ? String(query.sort) : 'newest',
  }
}

function buildQuery({ page = 1 } = {}) {
  const query = {
    search: filters.value.search.trim() || undefined,
    category_id: filters.value.category_id || undefined,
    location: filters.value.location.trim() || undefined,
    work_type: filters.value.work_type || undefined,
    experience_level: filters.value.experience_level || undefined,
    salary_min: filters.value.salary_min || undefined,
    salary_max: filters.value.salary_max || undefined,
    date_posted: filters.value.date_posted || undefined,
    sort: filters.value.sort || 'newest',
    page: page > 1 ? String(page) : undefined,
  }
  return Object.fromEntries(Object.entries(query).filter(([, value]) => value))
}

async function loadJobsFromRoute() {
  loading.value = true
  error.value = ''
  try {
    jobsResponse.value = await fetchJobs({ ...route.query, per_page: 12 })
  } catch {
    error.value = 'Backend error. Please try again.'
  } finally {
    loading.value = false
  }
}

function updateQuery(next) { router.replace({ query: next }) }

function onSearch() {
  updateQuery(buildQuery({ page: 1 }));
}

function onClearSearch() {
  filters.value.search = '';
  onSearch();
}

function onApplyFilters() { onSearch(); }
function onResetFilters() { onSearch(); }
function onSelectCategory(id) { filters.value.category_id = String(id || ''); onSearch(); }
function goToPage(p) { updateQuery(buildQuery({ page: p })) }

watch(() => route.query, () => { 
  syncLocalFromQuery(route.query); 
  loadJobsFromRoute(); 
}, { immediate: true, deep: true })

onMounted(async () => {
  try {
    categories.value = await fetchCategories()
  } catch {
    categories.value = []
  }
})
</script>

<template>
  <div class="max-w-[1550px] mx-auto px-2 sm:px-4 lg:px-6 py-6 sm:py-10 space-y-10 lg:space-y-14 min-h-screen font-sans">
    
    <header class="relative overflow-hidden p-6 sm:p-10 lg:p-14 rounded-[2rem] sm:rounded-[3rem] border border-purple-100/15 bg-[#171020]/85 backdrop-blur-3xl shadow-[0_24px_70px_rgba(12,5,20,0.38)]">
      <div class="inline-flex items-center rounded-full border border-violet-300/20 bg-violet-400/10 px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-violet-200 mb-5">Discover your next role</div>
      <h1 class="text-4xl sm:text-6xl lg:text-7xl font-[1000] tracking-tight text-white leading-none">Explore Careers</h1>
      <p class="mt-5 text-base sm:text-xl text-white/65 font-medium max-w-3xl leading-relaxed">
        Find opportunities from trusted teams, with filters built around the way you want to work.
      </p>
    </header>

    <div class="grid gap-12 lg:grid-cols-[420px,1fr] items-start">
      
      <aside class="space-y-10 sticky top-12">
        <div class="p-8 sm:p-10 rounded-[3rem] border border-purple-100/10 bg-[#120d1b]/90 backdrop-blur-3xl shadow-[0_24px_70px_rgba(12,5,20,0.42)]">
          <h3 class="text-white font-black text-xs uppercase tracking-[0.4em] mb-10 opacity-40">Discovery Tool</h3>
          
          <SearchBar 
            v-model="filters.search" 
            @search="onSearch" 
            @clear="onClearSearch" 
          />

          <div class="mt-12 pt-12 border-t border-white/10">
            <FiltersPanel v-model="filters" :categories="categories" @apply="onApplyFilters" @reset="onResetFilters" />
          </div>
          <div class="mt-12 pt-12 border-t border-white/10">
            <CategoryList :categories="categories" :active-id="filters.category_id" @select="onSelectCategory" />
          </div>
        </div>
      </aside>

      <section class="space-y-12">
        <div class="flex items-center justify-between px-10">
          <div>
            <h2 class="text-5xl font-[1000] tracking-tight text-white">Live Opportunities</h2>
            <p v-if="meta" class="text-sm font-black text-fuchsia-200 uppercase tracking-[0.5em] mt-4">
              {{ meta.total }} Results Discovered
            </p>
          </div>
          <button @click="loadJobsFromRoute" class="p-6 rounded-2xl bg-violet-600 hover:bg-violet-500 transition-all text-white shadow-xl shadow-purple-900/40 transform hover:scale-105">
            <svg :class="{ 'animate-spin': loading }" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
          </button>
        </div>

        <div v-if="loading" class="grid gap-10 md:grid-cols-2">
          <div v-for="n in 6" :key="n" class="h-[450px] rounded-[4rem] bg-white/5 animate-pulse border border-white/5"></div>
        </div>

        <div v-else-if="jobs.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
            <div class="text-9xl mb-8">🔍</div>
            <h3 class="text-4xl font-black text-white">No matches found</h3>
            <p class="text-white/40 text-xl mt-4">Try adjusting your keywords or filters.</p>
        </div>

        <div v-else class="grid gap-10 md:grid-cols-1 xl:grid-cols-2 items-stretch">
          <Motion 
            v-for="(job, index) in jobs" 
            :key="job.id"
            :initial="{ opacity: 0, y: 40 }"
            :animate="{ opacity: 1, y: 0 }"
            :transition="{ delay: index * 0.05 }"
            class="flex" 
          >
            <RouterLink
              :to="{ name: 'job-details', params: { id: job.id }, query: route.query }"
              class="group relative flex flex-col w-full min-h-[390px] p-8 sm:p-10 rounded-[2.5rem] sm:rounded-[3rem] border border-purple-100/10 bg-[#171020]/90 hover:bg-[#21152c]/95 backdrop-blur-3xl transition-all duration-500 hover:-translate-y-1.5 shadow-[0_24px_70px_rgba(8,3,14,0.45)] hover:shadow-[0_30px_80px_rgba(70,30,100,0.3)] overflow-hidden"
            >
              <div class="relative z-10 flex flex-col h-full">
                <div class="flex justify-between items-start mb-10">
                  <div class="w-20 h-20 rounded-[1.5rem] bg-violet-600 flex items-center justify-center text-white text-4xl font-[1000] shadow-2xl flex-shrink-0 overflow-hidden border border-white/10">
                    <img 
                      v-if="job.company_logo" 
                      :src="job.company_logo" 
                      @error="(e) => e.target.src = 'https://ui-avatars.com/api/?name=' + (job.companyName || 'J')"
                      class="w-full h-full object-cover"
                    />
                    <span v-else>{{ job.companyName?.[0] || 'J' }}</span>
                  </div>
                  <span class="px-6 py-2 rounded-2xl bg-violet-500/25 border border-violet-300/30 text-[11px] font-[1000] text-violet-100 uppercase tracking-widest shadow-lg backdrop-blur-md">
                    {{ job.workType || 'Remote' }}
                  </span>
                </div>

                <div class="space-y-4 mb-8 flex-grow">
                  <h3 class="text-4xl font-black text-white leading-tight tracking-tighter group-hover:text-fuchsia-200 transition-colors line-clamp-2 min-h-[5.5rem]">
                    {{ job.title }}
                  </h3>
                  <p class="text-xl font-bold text-white/50">{{ job.companyName || 'Top Company' }}</p>
                </div>

                <div class="flex flex-wrap gap-4 mt-auto">
                  <span v-if="job.location" class="tag-modern">📍 {{ job.location }}</span>
                  <span v-if="job.experienceLevel" class="tag-modern">🎓 {{ job.experienceLevel }}</span>
                </div>
              </div>

              <div class="absolute bottom-12 right-12 opacity-0 group-hover:opacity-100 translate-x-6 group-hover:translate-x-0 transition-all duration-500">
                <div class="w-16 h-16 rounded-full bg-white text-purple-900 flex items-center justify-center shadow-2xl">
                  <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                    <path d="M14 5l7 7m0 0l-7 7m7-7H3" />
                  </svg>
                </div>
              </div>
            </RouterLink>
          </Motion>
        </div>

        <div v-if="meta && meta.last_page > 1" class="pt-20 flex items-center justify-center gap-10">
          <button @click="goToPage(meta.current_page - 1)" :disabled="meta.current_page <= 1" class="nav-control">Prev</button>
          <div class="flex items-center gap-6 bg-black/55 backdrop-blur-2xl px-10 py-5 rounded-[2.5rem] border border-white/10 shadow-2xl">
             <span class="text-2xl font-black text-white">{{ meta.current_page }}</span>
             <span class="text-xs font-black text-white/25 uppercase tracking-[0.3em]">of {{ meta.last_page }}</span>
          </div>
          <button @click="goToPage(meta.current_page + 1)" :disabled="meta.current_page >= meta.last_page" class="nav-control">Next</button>
        </div>
      </section>
    </div>
  </div>
</template>

<style scoped>
.tag-modern {
  @apply px-5 py-2.5 rounded-2xl bg-black/40 border border-white/5 text-xs font-black text-white/80 uppercase tracking-tighter backdrop-blur-2xl transition-all group-hover:border-white/20 group-hover:text-white group-hover:bg-black/60;
}

.nav-control {
  @apply px-12 py-6 rounded-[2.5rem] bg-violet-600 text-white text-[10px] font-black uppercase tracking-[0.4em] shadow-2xl transition-all hover:bg-violet-500 hover:-translate-y-1 disabled:opacity-5 disabled:grayscale;
}

h1, h2, h3 {
  letter-spacing: -0.04em;
  -webkit-font-smoothing: antialiased;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;  
  overflow: hidden;
}
</style>