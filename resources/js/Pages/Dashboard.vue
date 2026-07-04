<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    todaySchedule: Object,
});

const cards = [
    { key: 'totalOfficeHours', label: 'Total Office Hours', icon: 'mdi-calendar-multiple', color: 'primary' },
    { key: 'activeOfficeHours', label: 'Active Office Hours', icon: 'mdi-calendar-check', color: 'secondary' },
    { key: 'totalEventSlots', label: 'Total Event Slots', icon: 'mdi-timetable', color: 'accent' },
    { key: 'todayScheduleCount', label: "Today's Schedule", icon: 'mdi-clock-outline', color: 'info' },
];
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>Dashboard</template>

        <v-row>
            <v-col v-for="card in cards" :key="card.key" cols="12" sm="6" lg="3">
                <v-card rounded="lg" elevation="1">
                    <v-card-text class="d-flex align-center ga-4">
                        <v-avatar :color="card.color" variant="tonal" size="48">
                            <v-icon :icon="card.icon" />
                        </v-avatar>
                        <div>
                            <div class="text-caption text-medium-emphasis">{{ card.label }}</div>
                            <div class="text-h5 font-weight-bold">{{ stats?.[card.key] ?? 0 }}</div>
                        </div>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>

        <v-row class="mt-2">
            <v-col cols="12" lg="8">
                <v-card rounded="lg" elevation="1">
                    <v-toolbar color="transparent" density="comfortable">
                        <v-toolbar-title>Today's Schedule</v-toolbar-title>
                        <v-spacer />
                        <Link href="/office-hours">
                            <v-btn color="primary" variant="flat" prepend-icon="mdi-calendar-clock">Manage</v-btn>
                        </Link>
                    </v-toolbar>
                    <v-divider />
                    <v-list lines="two">
                        <v-list-item
                            v-for="event in todaySchedule.data"
                            :key="event.id"
                            :title="event.title"
                            :subtitle="`${event.start_time} - ${event.end_time} | ${event.duration} min`"
                        >
                            <template #prepend>
                                <v-avatar :style="{ backgroundColor: event.color }" size="12" />
                            </template>
                            <template #append>
                                <v-chip size="small" variant="tonal">{{ event.event_type_label }}</v-chip>
                            </template>
                        </v-list-item>
                        <v-list-item v-if="todaySchedule.data.length === 0" title="No events scheduled" subtitle="Create an office hour and add event slots." />
                    </v-list>
                </v-card>
            </v-col>
            <v-col cols="12" lg="4">
                <v-card rounded="lg" elevation="1">
                    <v-card-title>Quick Actions</v-card-title>
                    <v-card-text class="d-grid ga-3">
                        <Link href="/office-hours">
                            <v-btn block color="primary" prepend-icon="mdi-plus">Create Office Hour</v-btn>
                        </Link>
                        <Link href="/office-hours">
                            <v-btn block color="secondary" variant="tonal" prepend-icon="mdi-timeline-clock-outline">View Timelines</v-btn>
                        </Link>
                    </v-card-text>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>
