<script setup>
defineProps({
    modelValue: String,
    label: String,
    errorMessages: [String, Array],
});

const emit = defineEmits(['update:modelValue']);
</script>

<template>
    <v-text-field
        :model-value="modelValue"
        :label="label"
        type="time"
        density="comfortable"
        variant="outlined"
        :error-messages="errorMessages"
        @update:model-value="emit('update:modelValue', $event)"
    />
</template>
