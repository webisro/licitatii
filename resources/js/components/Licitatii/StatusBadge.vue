<template>
    <span 
        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
        :class="badgeClass"
    >
        {{ label }}
    </span>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true
    }
});

const statusMap = {
    'gasita': { label: 'Găsită', class: 'bg-slate-100 text-slate-800' },
    'in_scriere': { label: 'În Scriere', class: 'bg-yellow-100 text-yellow-800' },
    'trimisa': { label: 'Trimisă', class: 'bg-blue-100 text-blue-800' },
    'in_asteptare': { label: 'În Așteptare', class: 'bg-purple-100 text-purple-800' },
    'acceptata': { label: 'Acceptată', class: 'bg-green-100 text-green-800' },
    'refuzata': { label: 'Refuzată', class: 'bg-red-100 text-red-800' },
};

const badgeClass = computed(() => {
    return statusMap[props.status]?.class || 'bg-gray-100 text-gray-800';
});

const label = computed(() => {
    return statusMap[props.status]?.label || props.status;
});
</script>
