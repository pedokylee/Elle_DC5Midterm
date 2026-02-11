<template>
    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h2 class="text-2xl md:text-3xl font-bold text-gray-900">
                        Welcome back, {{ $page.props.auth.user.name }}!
                    </h2>
                    <p class="text-gray-600 mt-1">{{ $page.props.auth.user.email }}</p>
                </div>
                <Link :href="route('dashboard.jobs.create')" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Post New Job
                </Link>
            </div>
        </template>

        <div class="py-6 md:py-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <!-- Stats Grid -->
                <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <StatCard 
                        title="Total Jobs Posted"
                        :value="stats.total_jobs"
                        icon="briefcase"
                        color="blue"
                    />
                    <StatCard 
                        title="Active Jobs"
                        :value="stats.active_jobs"
                        subtitle="Currently hiring"
                        icon="chart"
                        color="green"
                    />
                    <StatCard 
                        title="Total Applications"
                        :value="stats.total_applications"
                        icon="users"
                        color="purple"
                    />
                    <StatCard 
                        title="Pending Reviews"
                        :value="stats.pending_applications"
                        subtitle="Need attention"
                        icon="clock"
                        color="orange"
                    />
                </div>

                <!-- Recent Jobs and Applications -->
                <div class="grid lg:grid-cols-2 gap-8">
                    <!-- Recent Jobs -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold text-gray-900">Recent Job Postings</h3>
                                <Link :href="route('dashboard.jobs.index')" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    View All
                                </Link>
                            </div>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div v-for="job in recentJobs" :key="job.id" class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 mb-1">{{ job.title }}</h4>
                                        <p class="text-sm text-gray-600 mb-2">{{ job.company }} • {{ job.location }}</p>
                                        <div class="flex items-center gap-3">
                                            <span :class="getStatusBadgeClass(job.status)" class="px-2 py-1 rounded-full text-xs font-semibold">
                                                {{ job.status }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                {{ job.applications_count }} applications
                                            </span>
                                        </div>
                                    </div>
                                    <Link :href="route('dashboard.jobs.edit', job.id)" class="text-gray-400 hover:text-gray-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </Link>
                                </div>
                            </div>
                            <div v-if="recentJobs.length === 0" class="p-6 text-center text-gray-500">
                                No jobs posted yet. <Link :href="route('dashboard.jobs.create')" class="text-blue-600 hover:text-blue-700">Create your first job posting</Link>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Applications -->
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                        <div class="p-6 border-b border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-900">Recent Applications</h3>
                        </div>
                        <div class="divide-y divide-gray-200">
                            <div v-for="application in recentApplications" :key="application.id" class="p-6 hover:bg-gray-50 transition-colors">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-900 mb-1">{{ application.applicant_name }}</h4>
                                        <p class="text-sm text-gray-600 mb-2">Applied for: {{ application.job_posting.title }}</p>
                                        <div class="flex items-center gap-3">
                                            <span :class="getApplicationStatusClass(application.status)" class="px-2 py-1 rounded-full text-xs font-semibold">
                                                {{ application.status }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                {{ formatDate(application.applied_at) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-if="recentApplications.length === 0" class="p-6 text-center text-gray-500">
                                No applications yet
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import StatCard from '@/Components/StatCard.vue';

defineProps({
    stats: Object,
    recentJobs: Array,
    recentApplications: Array,
});

const getStatusBadgeClass = (status) => {
    const classes = {
        active: 'bg-green-100 text-green-700',
        inactive: 'bg-gray-100 text-gray-700',
        closed: 'bg-red-100 text-red-700',
        draft: 'bg-yellow-100 text-yellow-700',
    };
    return classes[status] || classes.active;
};

const getApplicationStatusClass = (status) => {
    const classes = {
        pending: 'bg-yellow-100 text-yellow-700',
        reviewed: 'bg-blue-100 text-blue-700',
        accepted: 'bg-green-100 text-green-700',
        rejected: 'bg-red-100 text-red-700',
    };
    return classes[status] || classes.pending;
};

const formatDate = (date) => {
    const now = new Date();
    const applied = new Date(date);
    const diffTime = Math.abs(now - applied);
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    if (diffDays === 0) return 'today';
    if (diffDays === 1) return 'yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    return applied.toLocaleDateString();
};
</script>