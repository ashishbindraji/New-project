<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import { useTheme } from 'vuetify';

const drawer = ref(true);
const snackbar = ref(false);
const snackbarText = ref('');
const page = usePage();
const theme = useTheme();

const navItems = [
    { title: 'Dashboard', icon: 'mdi-view-dashboard-outline', href: '/dashboard', active: 'dashboard' },
    { title: 'Office Hours', icon: 'mdi-calendar-clock', href: '/office-hours', active: 'office-hours.*' },
];

const user = computed(() => page.props.auth.user);
const roleLabel = computed(() => user.value?.roles?.join(', ') || 'User');

watch(
    () => page.props.flash,
    (flash) => {
        const message = flash?.success || flash?.error;
        if (message) {
            snackbarText.value = message;
            snackbar.value = true;
        }
    },
    { deep: true, immediate: true },
);

function logout() {
    router.post('/logout');
}

function toggleTheme() {
    theme.global.name.value = theme.global.current.value.dark ? 'light' : 'dark';
}
</script>

<template>
    <v-app>
        <v-navigation-drawer v-model="drawer" color="surface" width="272">
            <div class="px-5 py-5">
                <div class="text-h6 font-weight-bold">Office Hours</div>
                <div class="text-caption text-medium-emphasis">School schedule management</div>
            </div>

            <v-divider />

            <v-list nav density="comfortable" class="pa-3">
                <v-list-item
                    v-for="item in navItems"
                    :key="item.title"
                    :href="item.href"
                    :active="route().current(item.active)"
                    :prepend-icon="item.icon"
                    :title="item.title"
                    rounded="lg"
                />
            </v-list>
        </v-navigation-drawer>

        <v-app-bar color="surface" elevation="1">
            <v-app-bar-nav-icon @click="drawer = !drawer" />
            <v-toolbar-title>
                <slot name="header" />
            </v-toolbar-title>
            <v-spacer />
            <v-btn icon="mdi-theme-light-dark" variant="text" @click="toggleTheme" />
            <v-menu>
                <template #activator="{ props }">
                    <v-btn v-bind="props" variant="text" append-icon="mdi-chevron-down">
                        {{ user.name }}
                    </v-btn>
                </template>
                <v-list min-width="240">
                    <v-list-item :title="user.name" :subtitle="roleLabel" prepend-icon="mdi-account-circle-outline" />
                    <v-divider />
                    <v-list-item :href="route('profile.edit')" title="Profile" prepend-icon="mdi-account-cog-outline" />
                    <v-list-item title="Log Out" prepend-icon="mdi-logout" @click="logout" />
                </v-list>
            </v-menu>
        </v-app-bar>

        <v-main>
            <v-container fluid class="pa-4 pa-md-6">
                <slot />
            </v-container>
        </v-main>

        <v-snackbar v-model="snackbar" color="primary" timeout="3500">
            {{ snackbarText }}
        </v-snackbar>
    </v-app>
</template>
