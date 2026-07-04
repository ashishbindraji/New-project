<script setup>
import ConfirmDialog from '@/Components/ConfirmDialog.vue';
import EventFormDialog from '@/Components/OfficeHours/EventFormDialog.vue';
import OfficeHourDialog from '@/Components/OfficeHours/OfficeHourDialog.vue';
import Timeline from '@/Components/OfficeHours/Timeline.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import draggable from 'vuedraggable';
import { computed, ref, watch } from 'vue';

const props = defineProps({
    officeHours: Object,
    academicYears: Object,
    filters: Object,
    statuses: Object,
});

const eventTypes = {
    office_open: 'Office Open',
    office_close: 'Office Close',
    prayer_time: 'Prayer Time',
    assembly: 'Assembly',
    break: 'Break',
    lunch_break: 'Lunch Break',
    period: 'Period',
    activity: 'Activity',
    custom_event: 'Custom Event',
};

const academicYears = computed(() => props.academicYears.data || []);
const officeHourRows = computed(() => props.officeHours.data || []);
const selectedOfficeHour = ref(officeHourRows.value[0] || null);
const officeHourDialog = ref(false);
const eventDialog = ref(false);
const deleteDialog = ref(false);
const deleteEventDialog = ref(false);
const editingOfficeHour = ref(null);
const editingEvent = ref(null);
const deletingOfficeHour = ref(null);
const deletingEvent = ref(null);
const events = ref([]);
const eventsLoading = ref(false);
const eventFilters = ref({ event_type: null, status: null, date: null });
const filtersForm = useForm({
    academic_year_id: props.filters.academic_year_id || null,
    status: props.filters.status || null,
});
const deleteForm = useForm({});

watch(officeHourRows, (rows) => {
    if (!selectedOfficeHour.value && rows.length) selectedOfficeHour.value = rows[0];
});

watch(selectedOfficeHour, () => loadEvents(), { immediate: true });

async function loadEvents() {
    if (!selectedOfficeHour.value) {
        events.value = [];
        return;
    }

    eventsLoading.value = true;
    const params = new URLSearchParams();
    if (eventFilters.value.event_type) params.append('event_type', eventFilters.value.event_type);
    if (eventFilters.value.status) params.append('status', eventFilters.value.status);

    const response = await axios.get(`/office-hours/${selectedOfficeHour.value.id}/events?${params.toString()}`);
    events.value = response.data.data;
    eventsLoading.value = false;
}

function applyFilters() {
    filtersForm.get('/office-hours', { preserveState: true, preserveScroll: true });
}

function openCreateOfficeHour() {
    editingOfficeHour.value = null;
    officeHourDialog.value = true;
}

function openEditOfficeHour(officeHour) {
    editingOfficeHour.value = officeHour;
    officeHourDialog.value = true;
}

function confirmDeleteOfficeHour(officeHour) {
    deletingOfficeHour.value = officeHour;
    deleteDialog.value = true;
}

function deleteOfficeHour() {
    deleteForm.delete(`/office-hours/${deletingOfficeHour.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteDialog.value = false;
            deletingOfficeHour.value = null;
        },
    });
}

function openCreateEvent() {
    editingEvent.value = null;
    eventDialog.value = true;
}

function openEditEvent(event) {
    editingEvent.value = event;
    eventDialog.value = true;
}

function confirmDeleteEvent(event) {
    deletingEvent.value = event;
    deleteEventDialog.value = true;
}

function deleteEvent() {
    deleteForm.delete(`/events/${deletingEvent.value.id}`, {
        preserveScroll: true,
        onSuccess: () => {
            deleteEventDialog.value = false;
            deletingEvent.value = null;
            loadEvents();
        },
    });
}

function reorderEvents() {
    router.post(
        `/office-hours/${selectedOfficeHour.value.id}/events/reorder`,
        { events: events.value.map((event) => event.id) },
        { preserveScroll: true, onSuccess: loadEvents },
    );
}
</script>

<template>
    <Head title="Office Hours" />

    <AuthenticatedLayout>
        <template #header>Office Hours</template>

        <v-row>
            <v-col cols="12">
                <v-card rounded="lg" elevation="1">
                    <v-toolbar color="transparent">
                        <v-toolbar-title>Office Hours</v-toolbar-title>
                        <v-spacer />
                        <v-btn color="primary" prepend-icon="mdi-plus" variant="flat" @click="openCreateOfficeHour">New</v-btn>
                    </v-toolbar>
                    <v-divider />
                    <v-card-text>
                        <v-row align="center">
                            <v-col cols="12" md="4">
                                <v-select
                                    v-model="filtersForm.academic_year_id"
                                    :items="academicYears"
                                    item-title="name"
                                    item-value="id"
                                    label="Academic Year"
                                    clearable
                                    variant="outlined"
                                    density="comfortable"
                                    hide-details
                                />
                            </v-col>
                            <v-col cols="12" md="3">
                                <v-select v-model="filtersForm.status" :items="Object.keys(statuses)" label="Status" clearable variant="outlined" density="comfortable" hide-details />
                            </v-col>
                            <v-col cols="12" md="2">
                                <v-btn block color="secondary" variant="tonal" prepend-icon="mdi-filter-outline" @click="applyFilters">Filter</v-btn>
                            </v-col>
                        </v-row>
                    </v-card-text>
                    <v-data-table
                        :headers="[
                            { title: 'Name', key: 'name' },
                            { title: 'Academic Year', key: 'academic_year.name' },
                            { title: 'Start Time', key: 'start_time' },
                            { title: 'End Time', key: 'end_time' },
                            { title: 'Total Slots', key: 'total_slots' },
                            { title: 'Status', key: 'status' },
                            { title: 'Actions', key: 'actions', sortable: false, align: 'end' },
                        ]"
                        :items="officeHourRows"
                        item-value="id"
                        density="comfortable"
                        @click:row="(_, row) => (selectedOfficeHour = row.item)"
                    >
                        <template #item.status="{ item }">
                            <v-chip :color="item.status === 'active' ? 'success' : 'grey'" size="small" variant="tonal">{{ item.status }}</v-chip>
                        </template>
                        <template #item.actions="{ item }">
                            <v-btn icon="mdi-pencil" size="small" variant="text" @click.stop="openEditOfficeHour(item)" />
                            <v-btn icon="mdi-delete-outline" size="small" variant="text" color="error" @click.stop="confirmDeleteOfficeHour(item)" />
                        </template>
                    </v-data-table>
                </v-card>
            </v-col>

            <v-col cols="12" lg="7">
                <v-card rounded="lg" elevation="1">
                    <v-toolbar color="transparent">
                        <v-toolbar-title>{{ selectedOfficeHour?.name || 'Event Slots' }}</v-toolbar-title>
                        <v-spacer />
                        <v-btn :disabled="!selectedOfficeHour" color="primary" variant="flat" prepend-icon="mdi-plus" @click="openCreateEvent">Add Slot</v-btn>
                    </v-toolbar>
                    <v-divider />
                    <v-card-text>
                        <v-row>
                            <v-col cols="12" md="4">
                                <v-select
                                    v-model="eventFilters.event_type"
                                    :items="Object.entries(eventTypes).map(([value, title]) => ({ value, title }))"
                                    item-title="title"
                                    item-value="value"
                                    label="Event Type"
                                    clearable
                                    variant="outlined"
                                    density="comfortable"
                                    hide-details
                                    @update:model-value="loadEvents"
                                />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-text-field v-model="eventFilters.date" type="date" label="Date" variant="outlined" density="comfortable" hide-details />
                            </v-col>
                            <v-col cols="12" md="4">
                                <v-select v-model="eventFilters.status" :items="['active', 'inactive']" label="Status" clearable variant="outlined" density="comfortable" hide-details @update:model-value="loadEvents" />
                            </v-col>
                        </v-row>
                    </v-card-text>
                    <v-table density="comfortable">
                        <thead>
                            <tr>
                                <th style="width: 42px"></th>
                                <th>Event Type</th>
                                <th>Title</th>
                                <th>Start Time</th>
                                <th>End Time</th>
                                <th>Duration</th>
                                <th>Status</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <draggable v-model="events" tag="tbody" item-key="id" handle=".drag-handle" @end="reorderEvents">
                            <template #item="{ element }">
                                <tr>
                                    <td><v-icon class="drag-handle" icon="mdi-drag" /></td>
                                    <td><v-chip size="small" variant="tonal">{{ element.event_type_label }}</v-chip></td>
                                    <td>{{ element.title }}</td>
                                    <td>{{ element.start_time }}</td>
                                    <td>{{ element.end_time }}</td>
                                    <td>{{ element.duration }} min</td>
                                    <td><v-chip :color="element.status === 'active' ? 'success' : 'grey'" size="small" variant="tonal">{{ element.status }}</v-chip></td>
                                    <td class="text-right">
                                        <v-btn icon="mdi-pencil" size="small" variant="text" @click="openEditEvent(element)" />
                                        <v-btn icon="mdi-delete-outline" size="small" variant="text" color="error" @click="confirmDeleteEvent(element)" />
                                    </td>
                                </tr>
                            </template>
                        </draggable>
                    </v-table>
                    <v-progress-linear v-if="eventsLoading" indeterminate color="primary" />
                </v-card>
            </v-col>

            <v-col cols="12" lg="5">
                <v-card rounded="lg" elevation="1">
                    <v-card-title>Timeline View</v-card-title>
                    <v-card-text>
                        <Timeline :events="events" />
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <OfficeHourDialog v-model="officeHourDialog" :office-hour="editingOfficeHour" :academic-years="academicYears" :statuses="statuses" />
        <EventFormDialog v-model="eventDialog" :office-hour="selectedOfficeHour" :event="editingEvent" :event-types="eventTypes" @saved="loadEvents" />
        <ConfirmDialog
            v-model="deleteDialog"
            title="Delete Office Hour"
            :text="`Delete ${deletingOfficeHour?.name || 'this office hour'} and all event slots?`"
            :loading="deleteForm.processing"
            @confirm="deleteOfficeHour"
        />
        <ConfirmDialog
            v-model="deleteEventDialog"
            title="Delete Event Slot"
            :text="`Delete ${deletingEvent?.title || 'this event slot'}?`"
            :loading="deleteForm.processing"
            @confirm="deleteEvent"
        />
    </AuthenticatedLayout>
</template>

<style scoped>
.drag-handle {
    cursor: grab;
}
</style>
