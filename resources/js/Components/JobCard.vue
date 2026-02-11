<template>
    <div class="group bg-white rounded-xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100 hover:-translate-y-1">
        <!-- Featured Badge -->
        <div v-if="job.is_featured" class="bg-gradient-to-r from-amber-500 to-orange-500 px-4 py-1 text-white text-xs font-semibold">
            ⭐ FEATURED
        </div>

        <div class="p-6">
            <!-- Company Logo Placeholder -->
            <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-teal-500 rounded-lg flex items-center justify-center text-white font-bold text-xl mb-4">
                {{ job.company.charAt(0) }}
            </div>

            <!-- Job Title -->
            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                {{ job.title }}
            </h3>

            <!-- Company Name -->
            <p class="text-gray-600 font-medium mb-4 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                {{ job.company }}
            </p>

            <!-- Job Details -->
            <div class="space-y-2 mb-4">
                <!-- Location -->
                <div class="flex items-center gap-2 text-gray-600 text-sm">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    {{ job.location }}
                </div>

                <!-- Salary -->
                <div class="flex items-center gap-2 text-gray-600 text-sm">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    {{ job.salary_range || 'Competitive' }}
                </div>
            </div>

            <!-- Employment Type Badge -->
            <div class="flex items-center gap-2 mb-4">
                <span :class="getEmploymentTypeBadgeClass(job.employment_type)" class="px-3 py-1 rounded-full text-xs font-semibold">
                    {{ job.employment_type }}
                </span>
                <span v-if="job.category" class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-semibold">
                    {{ job.category }}
                </span>
            </div>

            <!-- Posted Date -->
            <p class="text-xs text-gray-500 mb-4">
                Posted {{ formatDate(job.created_at) }}
            </p>

            <!-- Action Button -->
            <Link 
                :href="route('jobs.show', job.id)" 
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-4 py-2.5 rounded-lg font-semibold transition-all duration-300 flex items-center justify-center gap-2 group-hover:shadow-lg"
            >
                View Details
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </Link>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';

defineProps({
    job: {
        type: Object,
        required: true
    }
});

const getEmploymentTypeBadgeClass = (type) => {
    const classes = {
        'Full-time': 'bg-blue-100 text-blue-700',
        'Part-time': 'bg-purple-100 text-purple-700',
        'Contract': 'bg-orange-100 text-orange-700',
        'Remote': 'bg-green-100 text-green-700',
        'Internship': 'bg-pink-100 text-pink-700',
    };
    return classes[type] || 'bg-gray-100 text-gray-700';
};

const formatDate = (date) => {
    const now = new Date();
    const posted = new Date(date);
    const diffTime = Math.abs(now - posted);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'today';
    if (diffDays === 1) return 'yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
    return `${Math.floor(diffDays / 30)} months ago`;
};
</script>