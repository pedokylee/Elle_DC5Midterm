<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Navigation -->
        <nav class="bg-white border-b border-gray-200 sticky top-0 z-40">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16">
                    <Link :href="route('home')">
                        <ApplicationLogo class-name="w-10 h-10" />
                    </Link>
                    <div class="flex items-center gap-4">
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-gray-700 hover:text-blue-600 font-medium">
                            Dashboard
                        </Link>
                        <Link v-else :href="route('login')" class="text-gray-700 hover:text-blue-600 font-medium">
                            Sign In
                        </Link>
                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-2">Browse Jobs</h1>
                <p class="text-gray-600">{{ jobs.total }} opportunities waiting for you</p>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <div class="grid md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search Jobs</label>
                        <input 
                            v-model="filters.search"
                            @input="filterJobs"
                            type="text" 
                            placeholder="Job title, keywords, or company..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>

                    <!-- Location -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                        <input 
                            v-model="filters.location"
                            @input="filterJobs"
                            type="text" 
                            placeholder="City or remote"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>
                </div>

                <!-- Employment Type Filters -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">Employment Type</label>
                    <div class="flex flex-wrap gap-2">
                        <button 
                            v-for="type in employmentTypes" 
                            :key="type"
                            @click="toggleFilter(type)"
                            :class="filters.types.includes(type) ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="px-4 py-2 rounded-lg font-medium text-sm transition-all"
                        >
                            {{ type }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Results -->
            <div v-if="jobs.data.length > 0" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <JobCard v-for="job in jobs.data" :key="job.id" :job="job" />
            </div>

            <!-- Empty State -->
            <div v-else class="text-center py-16">
                <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">No jobs found</h3>
                <p class="text-gray-600 mb-4">Try adjusting your filters or search criteria</p>
                <button @click="clearFilters" class="text-blue-600 hover:text-blue-700 font-medium">
                    Clear all filters
                </button>
            </div>

            <!-- Pagination -->
            <div v-if="jobs.data.length > 0" class="mt-8 flex justify-center">
                <div class="flex items-center gap-2">
                    <Link 
                        v-for="link in jobs.links" 
                        :key="link.label"
                        :href="link.url"
                        :class="link.active ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'"
                        class="px-4 py-2 rounded-lg border border-gray-300 font-medium text-sm transition-all"
                        v-html="link.label"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import JobCard from '@/Components/JobCard.vue';

defineProps({
    jobs: Object,
});

const employmentTypes = ['Full-time', 'Part-time', 'Contract', 'Remote', 'Internship'];

const filters = reactive({
    search: '',
    location: '',
    types: [],
});

const toggleFilter = (type) => {
    const index = filters.types.indexOf(type);
    if (index > -1) {
        filters.types.splice(index, 1);
    } else {
        filters.types.push(type);
    }
    filterJobs();
};

const filterJobs = () => {
    router.get(route('jobs.index'), {
        search: filters.search,
        location: filters.location,
        types: filters.types,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const clearFilters = () => {
    filters.search = '';
    filters.location = '';
    filters.types = [];
    filterJobs();
};
</script>