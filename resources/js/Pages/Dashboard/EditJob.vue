<template>
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900">Edit Job Posting</h2>
        </template>

        <div class="py-6 md:py-12">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="bg-white rounded-xl shadow-sm p-6 md:p-8 space-y-6">
                    <!-- Job Title -->
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                            Job Title <span class="text-red-500">*</span>
                        </label>
                        <input 
                            id="title"
                            v-model="form.title" 
                            type="text" 
                            required
                            placeholder="e.g., Senior Software Engineer"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :class="{ 'border-red-500': form.errors.title }"
                        />
                        <p v-if="form.errors.title" class="mt-1 text-sm text-red-600">{{ form.errors.title }}</p>
                    </div>

                    <!-- Company -->
                    <div>
                        <label for="company" class="block text-sm font-semibold text-gray-700 mb-2">
                            Company Name <span class="text-red-500">*</span>
                        </label>
                        <input 
                            id="company"
                            v-model="form.company" 
                            type="text" 
                            required
                            placeholder="e.g., Tech Corp"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :class="{ 'border-red-500': form.errors.company }"
                        />
                        <p v-if="form.errors.company" class="mt-1 text-sm text-red-600">{{ form.errors.company }}</p>
                    </div>

                    <!-- Location -->
                    <div>
                        <label for="location" class="block text-sm font-semibold text-gray-700 mb-2">
                            Location <span class="text-red-500">*</span>
                        </label>
                        <input 
                            id="location"
                            v-model="form.location" 
                            type="text" 
                            required
                            placeholder="e.g., San Francisco, CA or Remote"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :class="{ 'border-red-500': form.errors.location }"
                        />
                        <p v-if="form.errors.location" class="mt-1 text-sm text-red-600">{{ form.errors.location }}</p>
                    </div>

                    <!-- Employment Type and Category -->
                    <div class="grid md:grid-cols-2 gap-6">
                        <div>
                            <label for="employment_type" class="block text-sm font-semibold text-gray-700 mb-2">
                                Employment Type <span class="text-red-500">*</span>
                            </label>
                            <select 
                                id="employment_type"
                                v-model="form.employment_type" 
                                required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                :class="{ 'border-red-500': form.errors.employment_type }"
                            >
                                <option value="">Select type</option>
                                <option value="Full-time">Full-time</option>
                                <option value="Part-time">Part-time</option>
                                <option value="Contract">Contract</option>
                                <option value="Remote">Remote</option>
                                <option value="Internship">Internship</option>
                            </select>
                            <p v-if="form.errors.employment_type" class="mt-1 text-sm text-red-600">{{ form.errors.employment_type }}</p>
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">
                                Category
                            </label>
                            <select 
                                id="category"
                                v-model="form.category" 
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            >
                                <option value="">Select category (optional)</option>
                                <option value="Technology">Technology</option>
                                <option value="Healthcare">Healthcare</option>
                                <option value="Finance">Finance</option>
                                <option value="Marketing">Marketing</option>
                                <option value="Education">Education</option>
                                <option value="Design">Design</option>
                                <option value="Sales">Sales</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>
                    </div>

                    <!-- Salary Range -->
                    <div>
                        <label for="salary_range" class="block text-sm font-semibold text-gray-700 mb-2">
                            Salary Range
                        </label>
                        <input 
                            id="salary_range"
                            v-model="form.salary_range" 
                            type="text" 
                            placeholder="e.g., $80,000 - $120,000 per year"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">
                            Job Description <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="description"
                            v-model="form.description" 
                            required
                            rows="6"
                            placeholder="Describe the role, responsibilities, and what makes this opportunity exciting..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                            :class="{ 'border-red-500': form.errors.description }"
                        ></textarea>
                        <p v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</p>
                    </div>

                    <!-- Requirements -->
                    <div>
                        <label for="requirements" class="block text-sm font-semibold text-gray-700 mb-2">
                            Requirements
                        </label>
                        <textarea 
                            id="requirements"
                            v-model="form.requirements" 
                            rows="4"
                            placeholder="List required skills, experience, education, etc. (one per line)"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        ></textarea>
                    </div>

                    <!-- Benefits -->
                    <div>
                        <label for="benefits" class="block text-sm font-semibold text-gray-700 mb-2">
                            Benefits
                        </label>
                        <textarea 
                            id="benefits"
                            v-model="form.benefits" 
                            rows="4"
                            placeholder="Health insurance, 401(k), flexible hours, remote work, etc. (one per line)"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        ></textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select 
                            id="status"
                            v-model="form.status" 
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        >
                            <option value="active">Active (Visible to job seekers)</option>
                            <option value="draft">Draft (Not visible)</option>
                            <option value="inactive">Inactive</option>
                            <option value="closed">Closed (Not accepting applications)</option>
                        </select>
                    </div>

                    <!-- Expiration Date -->
                    <div>
                        <label for="expires_at" class="block text-sm font-semibold text-gray-700 mb-2">
                            Application Deadline (Optional)
                        </label>
                        <input 
                            id="expires_at"
                            v-model="form.expires_at" 
                            type="date" 
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 pt-4">
                        <button 
                            type="submit" 
                            :disabled="form.processing"
                            class="flex-1 bg-gradient-to-r from-blue-600 to-blue-700 text-white px-6 py-3 rounded-lg font-semibold hover:shadow-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <span v-if="!form.processing">Update Job Posting</span>
                            <span v-else>Updating...</span>
                        </button>
                        <Link 
                            :href="route('dashboard.jobs.index')" 
                            class="flex-1 bg-gray-100 text-gray-700 px-6 py-3 rounded-lg font-semibold hover:bg-gray-200 transition-all text-center"
                        >
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    job: Object,
});

const form = useForm({
    title: props.job.title,
    company: props.job.company,
    description: props.job.description,
    location: props.job.location,
    salary_range: props.job.salary_range,
    employment_type: props.job.employment_type,
    category: props.job.category,
    requirements: props.job.requirements,
    benefits: props.job.benefits,
    status: props.job.status,
    expires_at: props.job.expires_at ? props.job.expires_at.split('T')[0] : '',
});

const submit = () => {
    form.put(route('dashboard.jobs.update', props.job.id));
};
</script>