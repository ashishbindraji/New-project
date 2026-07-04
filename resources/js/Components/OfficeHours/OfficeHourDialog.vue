<script setup>
import TimePicker from '@/Components/TimePicker.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    modelValue: Boolean,
    officeHour: Object,
    academicYears: Array,
    statuses: Object,
});

const emit = defineEmits(['update:modelValue']);

const isEdit = computed(() => Boolean(props.officeHour?.id));
const form = useForm({
    name: '',
    description: '',
    academic_year_id: null,
    start_time: '08:00',
    end_time: '15:00',
    status: 'active',
});

watch(
    () => props.officeHour,
    (officeHour) => {
        form.clearErrors();
        form.defaults();
        form.name = officeHour?.name || '';
        form.description = officeHour?.description || '';
        form.academic_year_id = officeHour?.academic_year_id || props.academicYears?.[0]?.id || null;
        form.start_time = officeHour?.start_time || '08:00';
        form.end_time = officeHour?.end_time || '15:00';
        form.status = officeHour?.status || 'active';
    },
    { immediate: true },
);

function submit() {
    const options = {
        preserveScroll: true,
        onSuccess: () => emit('update:modelValue', false),
    };

    if (isEdit.value) {
        form.put(`/office-hours/${props.officeHour.id}`, options);
        return;
    }

    form.post('/office-hours', options);
}
</script>

<template>
    <v-dialog :model-value="modelValue" max-width="720" @update:model-value="emit('update:modelValue', $event)">
        <v-card rounded="lg">
            <v-card-title>{{ isEdit ? 'Edit Office Hour' : 'Create Office Hour' }}</v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12" md="7">
                        <v-text-field v-model="form.name" label="Name" variant="outlined" density="comfortable" :error-messages="form.errors.name" />
                    </v-col>
                    <v-col cols="12" md="5">
                        <v-select
                            v-model="form.academic_year_id"
                            :items="academicYears"
                            item-title="name"
                            item-value="id"
                            label="Academic Year"
                            variant="outlined"
                            density="comfortable"
                            :error-messages="form.errors.academic_year_id"
                        />
                    </v-col>
                    <v-col cols="12">
                        <v-textarea v-model="form.description" label="Description" rows="3" variant="outlined" density="comfortable" :error-messages="form.errors.description" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <TimePicker v-model="form.start_time" label="Start Time" :error-messages="form.errors.start_time" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <TimePicker v-model="form.end_time" label="End Time" :error-messages="form.errors.end_time" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-select
                            v-model="form.status"
                            :items="Object.entries(statuses).map(([value, title]) => ({ value, title }))"
                            item-title="title"
                            item-value="value"
                            label="Status"
                            variant="outlined"
                            density="comfortable"
                            :error-messages="form.errors.status"
                        />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn variant="text" @click="emit('update:modelValue', false)">Cancel</v-btn>
                <v-btn color="primary" variant="flat" :loading="form.processing" @click="submit">Save</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
