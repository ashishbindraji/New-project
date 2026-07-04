<script setup>
defineProps({
    events: Array,
});
</script>

<template>
    <div class="timeline">
        <div v-for="event in events" :key="event.id" class="timeline-row">
            <div class="timeline-time">
                <strong>{{ event.start_time }}</strong>
                <span>{{ event.end_time }}</span>
            </div>
            <div class="timeline-line">
                <span :style="{ backgroundColor: event.color }" />
            </div>
            <div class="timeline-card" :style="{ borderLeftColor: event.color }">
                <div class="d-flex align-center justify-space-between ga-3">
                    <div>
                        <div class="text-subtitle-2 font-weight-bold">{{ event.title }}</div>
                        <div class="text-caption text-medium-emphasis">{{ event.duration }} minutes</div>
                    </div>
                    <v-chip size="small" variant="tonal">{{ event.event_type_label }}</v-chip>
                </div>
                <div v-if="event.description" class="text-body-2 mt-2">{{ event.description }}</div>
            </div>
        </div>
        <v-empty-state v-if="events.length === 0" icon="mdi-timeline-clock-outline" title="No event slots" text="Add slots to build the timeline." />
    </div>
</template>

<style scoped>
.timeline {
    display: grid;
    gap: 14px;
}

.timeline-row {
    display: grid;
    grid-template-columns: 72px 28px minmax(0, 1fr);
    gap: 12px;
    align-items: stretch;
}

.timeline-time {
    display: grid;
    align-content: start;
    gap: 2px;
    font-size: 0.82rem;
}

.timeline-line {
    position: relative;
    display: flex;
    justify-content: center;
}

.timeline-line::before {
    content: "";
    width: 2px;
    background: rgba(var(--v-theme-on-surface), 0.14);
}

.timeline-line span {
    position: absolute;
    top: 2px;
    width: 14px;
    height: 14px;
    border-radius: 50%;
}

.timeline-card {
    border-left: 4px solid;
    border-radius: 8px;
    padding: 12px 14px;
    background: rgba(var(--v-theme-surface), 1);
    box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
}
</style>
