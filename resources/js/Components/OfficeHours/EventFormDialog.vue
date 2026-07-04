<script setup>
import TimePicker from '@/Components/TimePicker.vue';
import { useForm } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const props = defineProps({
    modelValue: Boolean,
    officeHour: Object,
    event: Object,
    eventTypes: Object,
});

const emit = defineEmits(['update:modelValue', 'saved']);

const isEdit = computed(() => Boolean(props.event?.id));
const endTimePreview = computed(() => {
    if (!form.start_time || !form.duration) return '';
    const [h, m] = form.start_time.split(':').map(Number);
    const total = h * 60 + m + Number(form.duration);
    return `${String(Math.floor(total / 60) % 24).padStart(2, '0')}:${String(total % 60).padStart(2, '0')}`;
});

const form = useForm({
    event_type: 'period',
    title: '',
    description: '',
    start_time: '08:00',
    duration: 45,
    color: '#1976D2',
    sort_order: null,
    status: 'active',
});

watch(
    () => props.event,
    (event) => {
        form.clearErrors();
        form.event_type = event?.event_type || 'period';
        form.title = event?.title || '';
        form.description = event?.description || '';
        form.start_time = event?.start_time || props.officeHour?.start_time || '08:00';
        form.duration = event?.duration || 45;
        form.color = event?.color || '#1976D2';
        form.sort_order = event?.sort_order || null;
        form.status = event?.status || 'active';
    },
    { immediate: true },
);

function submit() {
    const options = {
        preserveScroll: true,
        onSuccess: () => {
            emit('update:modelValue', false);
            emit('saved');
        },
    };

    if (isEdit.value) {
        form.put(`/events/${props.event.id}`, options);
        return;
    }

    form.post(`/office-hours/${props.officeHour.id}/events`, options);
}
</script>

<template>
    <v-dialog :model-value="modelValue" max-width="760" @update:model-value="emit('update:modelValue', $event)">
        <v-card rounded="lg">
            <v-card-title>{{ isEdit ? 'Edit Event Slot' : 'Add Event Slot' }}</v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12" md="5">
                        <v-select
                            v-model="form.event_type"
                            :items="Object.entries(eventTypes).map(([value, title]) => ({ value, title }))"
                            item-title="title"
                            item-value="value"
                            label="Event Type"
                            variant="outlined"
                            density="comfortable"
                            :error-messages="form.errors.event_type"
                        />
                    </v-col>
                    <v-col cols="12" md="7">
                        <v-text-field v-model="form.title" label="Title" variant="outlined" density="comfortable" :error-messages="form.errors.title" />
                    </v-col>
                    <v-col cols="12">
                        <v-textarea v-model="form.description" label="Description" rows="2" variant="outlined" density="comfortable" :error-messages="form.errors.description" />
                    </v-col>
                    <v-col cols="12" md="3">
                        <TimePicker v-model="form.start_time" label="Start Time" :error-messages="form.errors.start_time" />
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field v-model.number="form.duration" label="Duration" suffix="min" type="number" min="1" variant="outlined" density="comfortable" :error-messages="form.errors.duration" />
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field :model-value="endTimePreview" label="End Time" variant="outlined" density="comfortable" readonly />
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-select v-model="form.status" :items="['active', 'inactive']" label="Status" variant="outlined" density="comfortable" :error-messages="form.errors.status" />
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-text-field v-model="form.color" label="Color Code" variant="outlined" density="comfortable" :error-messages="form.errors.color">
                            <template #prepend-inner>
                                <span class="d-inline-block rounded" :style="{ width: '18px', height: '18px', backgroundColor: form.color }" />
                            </template>
                        </v-text-field>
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
