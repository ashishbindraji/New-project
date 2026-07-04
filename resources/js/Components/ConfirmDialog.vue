<script setup>
defineProps({
    modelValue: Boolean,
    title: String,
    text: String,
    loading: Boolean,
});

const emit = defineEmits(['update:modelValue', 'confirm']);
</script>

<template>
    <v-dialog :model-value="modelValue" max-width="440" @update:model-value="emit('update:modelValue', $event)">
        <v-card rounded="lg">
            <v-card-title>{{ title }}</v-card-title>
            <v-card-text>{{ text }}</v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn variant="text" @click="emit('update:modelValue', false)">Cancel</v-btn>
                <v-btn color="error" variant="flat" :loading="loading" @click="emit('confirm')">Delete</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
