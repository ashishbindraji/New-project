<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useTheme } from 'vuetify';

defineProps({
    eyebrow: {
        type: String,
        default: 'Office Hours Management',
    },
    title: {
        type: String,
        default: 'Coordinate every school day with clarity.',
    },
    subtitle: {
        type: String,
        default: 'A premium scheduling workspace for administrators, staff, and teachers.',
    },
});

const page = usePage();
const theme = useTheme();
const snackbar = ref(false);
const snackbarText = ref('');
const isDark = computed(() => theme.global.current.value.dark);

const highlights = [
    { icon: 'mdi-shield-check-outline', label: 'Role-aware access' },
    { icon: 'mdi-timeline-clock-outline', label: 'Conflict-free timelines' },
    { icon: 'mdi-school-outline', label: 'Built for institutions' },
];

watch(
    () => [page.props.flash, page.props.status],
    ([flash, status]) => {
        const message = flash?.success || flash?.error || status;
        if (message) {
            snackbarText.value = message;
            snackbar.value = true;
        }
    },
    { immediate: true, deep: true },
);

function toggleTheme() {
    theme.global.name.value = isDark.value ? 'light' : 'dark';
}
</script>

<template>
    <v-app>
        <main class="auth-shell">
            <section class="brand-panel" aria-label="Product overview">
                <div class="brand-topbar">
                    <div class="brand-mark" aria-hidden="true">
                        <v-icon icon="mdi-calendar-clock" size="26" />
                    </div>
                    <span class="brand-name">Office Hours</span>
                </div>

                <div class="brand-copy">
                    <div class="eyebrow">{{ eyebrow }}</div>
                    <h1>{{ title }}</h1>
                    <p>{{ subtitle }}</p>
                </div>

                <div class="highlight-grid">
                    <div v-for="item in highlights" :key="item.label" class="highlight-item">
                        <v-icon :icon="item.icon" size="22" />
                        <span>{{ item.label }}</span>
                    </div>
                </div>
            </section>

            <section class="form-panel" aria-label="Authentication form">
                <div class="form-toolbar">
                    <v-btn
                        :icon="isDark ? 'mdi-weather-sunny' : 'mdi-weather-night'"
                        variant="text"
                        :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                        @click="toggleTheme"
                    />
                </div>

                <Transition name="auth-card" mode="out-in">
                    <v-card class="auth-card" rounded="xl" elevation="0">
                        <slot />
                    </v-card>
                </Transition>
            </section>
        </main>

        <v-snackbar v-model="snackbar" color="primary" timeout="4200">
            {{ snackbarText }}
        </v-snackbar>
    </v-app>
</template>

<style scoped>
.auth-shell {
    min-height: 100vh;
    display: grid;
    grid-template-columns: minmax(0, 1.05fr) minmax(420px, 0.95fr);
    background:
        linear-gradient(135deg, rgba(21, 101, 192, 0.14), transparent 34%),
        linear-gradient(225deg, rgba(0, 105, 92, 0.16), transparent 32%),
        linear-gradient(180deg, rgba(173, 20, 87, 0.08), transparent 46%),
        rgb(var(--v-theme-background));
    color: rgb(var(--v-theme-on-background));
    overflow: hidden;
}

.brand-panel {
    position: relative;
    display: grid;
    align-content: space-between;
    padding: clamp(32px, 5vw, 72px);
    isolation: isolate;
}

.brand-panel::before {
    content: "";
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(rgba(var(--v-theme-on-background), 0.06) 1px, transparent 1px),
        linear-gradient(90deg, rgba(var(--v-theme-on-background), 0.06) 1px, transparent 1px);
    background-size: 48px 48px;
    mask-image: linear-gradient(90deg, black, transparent 78%);
    z-index: -1;
}

.brand-topbar,
.highlight-item {
    display: inline-flex;
    align-items: center;
    gap: 12px;
}

.brand-mark {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    background: linear-gradient(135deg, #1565c0, #00695c);
    color: white;
    box-shadow: 0 16px 38px rgba(21, 101, 192, 0.22);
}

.brand-name {
    font-weight: 800;
    font-size: 1.05rem;
    letter-spacing: 0;
}

.brand-copy {
    max-width: 680px;
}

.eyebrow {
    margin-bottom: 18px;
    color: rgb(var(--v-theme-primary));
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    font-size: 0.78rem;
}

h1 {
    font-size: clamp(2.5rem, 6vw, 5.7rem);
    line-height: 0.98;
    letter-spacing: 0;
    font-weight: 850;
    max-width: 11ch;
}

p {
    margin-top: 24px;
    max-width: 54ch;
    color: rgba(var(--v-theme-on-background), 0.72);
    font-size: clamp(1rem, 1.6vw, 1.25rem);
    line-height: 1.7;
}

.highlight-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

.highlight-item {
    min-height: 48px;
    padding: 0 16px;
    border: 1px solid rgba(var(--v-theme-on-background), 0.12);
    border-radius: 999px;
    background: rgba(var(--v-theme-surface), 0.56);
    backdrop-filter: blur(18px);
    color: rgba(var(--v-theme-on-background), 0.84);
    animation: lift-in 540ms ease both;
}

.form-panel {
    position: relative;
    display: grid;
    place-items: center;
    padding: 28px;
}

.form-toolbar {
    position: absolute;
    top: 22px;
    right: 24px;
}

.auth-card {
    width: min(100%, 470px);
    padding: clamp(24px, 4vw, 42px);
    border: 1px solid rgba(var(--v-theme-on-surface), 0.12);
    background: rgba(var(--v-theme-surface), 0.78);
    backdrop-filter: blur(24px);
    box-shadow: 0 28px 90px rgba(15, 23, 42, 0.16);
}

.auth-card-enter-active,
.auth-card-leave-active {
    transition: opacity 220ms ease, transform 220ms ease;
}

.auth-card-enter-from,
.auth-card-leave-to {
    opacity: 0;
    transform: translateY(10px);
}

@keyframes lift-in {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@media (max-width: 960px) {
    .auth-shell {
        grid-template-columns: 1fr;
        overflow: auto;
    }

    .brand-panel {
        min-height: 42vh;
        padding: 28px 22px;
    }

    h1 {
        max-width: 14ch;
    }

    .form-panel {
        padding: 0 16px 28px;
        align-items: start;
    }

    .form-toolbar {
        position: fixed;
        top: 12px;
        right: 12px;
        z-index: 2;
    }
}
</style>
