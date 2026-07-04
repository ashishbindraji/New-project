<script setup>
import { computed } from 'vue';

const props = defineProps({
    password: {
        type: String,
        default: '',
    },
});

const score = computed(() => {
    let value = 0;
    if (props.password.length >= 8) value += 25;
    if (/[A-Z]/.test(props.password)) value += 25;
    if (/[0-9]/.test(props.password)) value += 25;
    if (/[^A-Za-z0-9]/.test(props.password)) value += 25;
    return value;
});

const label = computed(() => {
    if (score.value >= 90) return 'Strong';
    if (score.value >= 65) return 'Good';
    if (score.value >= 35) return 'Fair';
    return 'Weak';
});

const color = computed(() => {
    if (score.value >= 90) return 'success';
    if (score.value >= 65) return 'primary';
    if (score.value >= 35) return 'warning';
    return 'error';
});
</script>

<template>
    <div class="mt-2" aria-live="polite">
        <div class="d-flex align-center justify-space-between mb-1">
            <span class="text-caption text-medium-emphasis">Password strength</span>
            <span class="text-caption font-weight-bold">{{ label }}</span>
        </div>
        <v-progress-linear :model-value="score" :color="color" height="7" rounded />
    </div>
</template>
