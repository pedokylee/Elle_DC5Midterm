<template>
    <div class="flex items-center gap-2">
        <svg 
            :class="className" 
            viewBox="0 0 48 48" 
            fill="none" 
            xmlns="http://www.w3.org/2000/svg"
        >
            <!-- Briefcase body -->
            <rect x="8" y="16" width="32" height="20" rx="2" :fill="iconColor" opacity="0.9"/>
            
            <!-- Briefcase top -->
            <path d="M8 18C8 16.8954 8.89543 16 10 16H38C39.1046 16 40 16.8954 40 18V20H8V18Z" :fill="iconColor"/>
            
            <!-- Handle -->
            <path d="M18 16V12C18 10.8954 18.8954 10 20 10H28C29.1046 10 30 10.8954 30 12V16" 
                  stroke="currentColor" 
                  stroke-width="2" 
                  stroke-linecap="round"/>
            
            <!-- Magnifying glass circle -->
            <circle cx="32" cy="32" r="8" stroke="currentColor" stroke-width="2.5" fill="white"/>
            
            <!-- Magnifying glass handle -->
            <path d="M37.5 37.5L42 42" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"/>
            
            <!-- Inner details -->
            <rect x="14" y="24" width="12" height="2" rx="1" fill="white" opacity="0.7"/>
        </svg>
        <span v-if="showText" class="text-xl font-bold bg-gradient-to-r from-blue-600 to-teal-600 bg-clip-text text-transparent">
            JobTracker
        </span>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    className: {
        type: String,
        default: 'w-10 h-10'
    },
    showText: {
        type: Boolean,
        default: true
    },
    theme: {
        type: String,
        default: 'blue' // blue, white, dark
    }
});

const iconColor = computed(() => {
    switch(props.theme) {
        case 'white':
            return 'white';
        case 'dark':
            return '#1e293b';
        default:
            return '#3b82f6';
    }
});
</script>