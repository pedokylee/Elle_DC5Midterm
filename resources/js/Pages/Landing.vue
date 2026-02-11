<template>
    <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white">
        <!-- Navigation -->
        <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-16 md:h-20">
                    <!-- Logo -->
                    <Link :href="route('home')" class="flex items-center">
                        <ApplicationLogo class-name="w-8 h-8 md:w-10 md:h-10" />
                    </Link>

                    <!-- Desktop Navigation -->
                    <div class="hidden md:flex items-center gap-8">
                        <Link :href="route('jobs.index')" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            Browse Jobs
                        </Link>
                        <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            Dashboard
                        </Link>
                        <template v-if="!$page.props.auth.user">
                            <Link :href="route('login')" class="text-gray-700 hover:text-blue-600 font-medium transition">
                                Sign In
                            </Link>
                            <Link :href="route('register')" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold hover:shadow-lg transition-all">
                                Get Started
                            </Link>
                        </template>
                        <Link v-else :href="route('logout')" method="post" as="button" class="text-gray-700 hover:text-blue-600 font-medium transition">
                            Logout
                        </Link>
                    </div>

                    <!-- Mobile Menu Button -->
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-lg hover:bg-gray-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path v-if="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div v-show="mobileMenuOpen" class="md:hidden border-t border-gray-200 bg-white">
                <div class="px-4 py-4 space-y-3">
                    <Link :href="route('jobs.index')" class="block text-gray-700 hover:text-blue-600 font-medium py-2">
                        Browse Jobs
                    </Link>
                    <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="block text-gray-700 hover:text-blue-600 font-medium py-2">
                        Dashboard
                    </Link>
                    <template v-if="!$page.props.auth.user">
                        <Link :href="route('login')" class="block text-gray-700 hover:text-blue-600 font-medium py-2">
                            Sign In
                        </Link>
                        <Link :href="route('register')" class="block bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-2.5 rounded-lg font-semibold text-center">
                            Get Started
                        </Link>
                    </template>
                </div>
            </div>
        </nav>

        <!-- Hero Section -->
        <section class="pt-24 md:pt-32 pb-12 md:pb-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center">
                    <!-- Left: Text Content -->
                    <div class="text-center md:text-left">
                        <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-900 mb-6 leading-tight">
                            Find Your
                            <span class="bg-gradient-to-r from-blue-600 to-teal-500 bg-clip-text text-transparent">
                                Dream Job
                            </span>
                            Today
                        </h1>
                        <p class="text-lg md:text-xl text-gray-600 mb-8 max-w-2xl mx-auto md:mx-0">
                            Connect with top employers and discover opportunities that match your skills and ambitions. Your next career move starts here.
                        </p>
                        
                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                            <Link :href="route('jobs.index')" class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-4 rounded-lg font-semibold text-lg hover:shadow-xl transition-all transform hover:-translate-y-0.5">
                                Browse Jobs
                            </Link>
                            <Link v-if="$page.props.auth.user" :href="route('dashboard.jobs.create')" class="bg-white border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-50 transition-all">
                                Post a Job
                            </Link>
                            <Link v-else :href="route('register')" class="bg-white border-2 border-blue-600 text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-50 transition-all">
                                Sign Up Free
                            </Link>
                        </div>
                    </div>

                    <!-- Right: Illustration -->
                    <div class="relative hidden md:block">
                        <div class="w-full h-96 bg-gradient-to-br from-blue-100 via-teal-50 to-purple-100 rounded-3xl flex items-center justify-center overflow-hidden">
                            <svg class="w-64 h-64 text-blue-600 opacity-20" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd" />
                                <path d="M2 13.692V16a2 2 0 002 2h12a2 2 0 002-2v-2.308A24.974 24.974 0 0110 15c-2.796 0-5.487-.46-8-1.308z" />
                            </svg>
                        </div>
                        <!-- Floating Cards -->
                        <div class="absolute top-10 -left-4 bg-white rounded-lg shadow-lg p-4 animate-float">
                            <p class="text-sm font-semibold text-gray-900">500+ Jobs</p>
                            <p class="text-xs text-gray-500">Available Now</p>
                        </div>
                        <div class="absolute bottom-10 -right-4 bg-white rounded-lg shadow-lg p-4 animate-float-delayed">
                            <p class="text-sm font-semibold text-gray-900">95% Success</p>
                            <p class="text-xs text-gray-500">Placement Rate</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Statistics Section -->
        <section class="py-12 md:py-16 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-blue-600 to-teal-600">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 md:gap-8">
                    <div class="text-center text-white">
                        <div class="text-3xl md:text-4xl lg:text-5xl font-bold mb-2">{{ stats.total_jobs }}+</div>
                        <div class="text-sm md:text-base opacity-90">Active Jobs</div>
                    </div>
                    <div class="text-center text-white">
                        <div class="text-3xl md:text-4xl lg:text-5xl font-bold mb-2">{{ stats.total_companies }}+</div>
                        <div class="text-sm md:text-base opacity-90">Companies</div>
                    </div>
                    <div class="text-center text-white">
                        <div class="text-3xl md:text-4xl lg:text-5xl font-bold mb-2">5K+</div>
                        <div class="text-sm md:text-base opacity-90">Job Seekers</div>
                    </div>
                    <div class="text-center text-white">
                        <div class="text-3xl md:text-4xl lg:text-5xl font-bold mb-2">95%</div>
                        <div class="text-sm md:text-base opacity-90">Success Rate</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Featured Jobs Section -->
        <section class="py-12 md:py-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Featured Opportunities</h2>
                    <p class="text-lg text-gray-600 max-w-2xl mx-auto">Discover handpicked positions from top companies looking for talented professionals like you</p>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
                    <JobCard v-for="job in featuredJobs" :key="job.id" :job="job" />
                </div>

                <div class="text-center">
                    <Link :href="route('jobs.index')" class="inline-flex items-center gap-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-3 rounded-lg font-semibold hover:shadow-lg transition-all">
                        View All Jobs
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>

        <!-- How It Works Section -->
        <section class="py-12 md:py-20 px-4 sm:px-6 lg:px-8 bg-gray-50">
            <div class="max-w-7xl mx-auto">
                <div class="text-center mb-12">
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">How It Works</h2>
                    <p class="text-lg text-gray-600">Get started in three simple steps</p>
                </div>

                <div class="grid md:grid-cols-3 gap-8">
                    <!-- Step 1 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                            1
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Create Account</h3>
                        <p class="text-gray-600">Sign up in seconds as an employer or job seeker. It's completely free to get started.</p>
                    </div>

                    <!-- Step 2 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                            2
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Post or Browse</h3>
                        <p class="text-gray-600">Employers post jobs easily. Job seekers explore thousands of opportunities tailored to their skills.</p>
                    </div>

                    <!-- Step 3 -->
                    <div class="text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold mx-auto mb-6">
                            3
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-3">Connect & Hire</h3>
                        <p class="text-gray-600">Streamlined application process connects the right talent with the right opportunities.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="py-16 md:py-24 px-4 sm:px-6 lg:px-8 bg-gradient-to-r from-blue-600 to-teal-600">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="text-3xl md:text-4xl lg:text-5xl font-bold text-white mb-6">Ready to Start Your Career Journey?</h2>
                <p class="text-lg md:text-xl text-white/90 mb-8">Join thousands of professionals finding their dream jobs every day</p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <Link :href="route('register')" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-semibold text-lg hover:shadow-xl transition-all">
                        Sign Up Now
                    </Link>
                    <Link :href="route('jobs.index')" class="bg-blue-500 text-white px-8 py-4 rounded-lg font-semibold text-lg hover:bg-blue-400 transition-all">
                        Explore Jobs
                    </Link>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="bg-gray-900 text-white py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div class="grid md:grid-cols-4 gap-8 mb-8">
                    <div>
                        <ApplicationLogo class-name="w-10 h-10 mb-4" theme="white" />
                        <p class="text-gray-400 text-sm">Connecting talent with opportunity since 2024.</p>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">For Job Seekers</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><Link :href="route('jobs.index')" class="hover:text-white transition">Browse Jobs</Link></li>
                            <li><a href="#" class="hover:text-white transition">Career Resources</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">For Employers</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><Link :href="route('register')" class="hover:text-white transition">Post a Job</Link></li>
                            <li><a href="#" class="hover:text-white transition">Pricing</a></li>
                        </ul>
                    </div>
                    <div>
                        <h4 class="font-semibold mb-4">Company</h4>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="#" class="hover:text-white transition">About Us</a></li>
                            <li><a href="#" class="hover:text-white transition">Contact</a></li>
                            <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                        </ul>
                    </div>
                </div>
                <div class="border-t border-gray-800 pt-8 text-center text-sm text-gray-400">
                    <p>&copy; 2024 JobTracker. All rights reserved.</p>
                </div>
            </div>
        </footer>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import { Link } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import JobCard from '@/Components/JobCard.vue';

defineProps({
    featuredJobs: Array,
    stats: Object,
});

const mobileMenuOpen = ref(false);
</script>

<style scoped>
@keyframes float {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-10px);
    }
}

.animate-float {
    animation: float 3s ease-in-out infinite;
}

.animate-float-delayed {
    animation: float 3s ease-in-out infinite;
    animation-delay: 1.5s;
}
</style>