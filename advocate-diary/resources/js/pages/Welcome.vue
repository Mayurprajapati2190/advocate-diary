<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import { dashboard, login } from '@/routes';
import { register } from '@/routes';

const page = usePage();
const dashboardUrl = computed(() =>
    page.props.currentTeam ? dashboard(page.props.currentTeam.slug).url : '/',
);
</script>

<template>
    <Head title="Advocate Diary" />

    <div class="chamber-shell flex min-h-screen flex-col">
        <header class="mx-auto flex w-full max-w-5xl items-center justify-between px-6 py-6">
            <div class="flex items-center gap-3">
                <AppLogoIcon class="size-14" />
                <div>
                    <p class="diary-kicker">Chamber diary</p>
                    <p class="text-lg font-semibold">Advocate Diary</p>
                </div>
            </div>
            <nav class="flex items-center gap-3">
                <Link v-if="page.props.auth.user" :href="dashboardUrl">
                    <Button class="bg-accent text-accent-foreground hover:bg-accent/90">Dashboard</Button>
                </Link>
                <template v-else>
                    <Link :href="login()">
                        <Button variant="secondary">Log in</Button>
                    </Link>
                    <Link :href="register()">
                        <Button class="bg-accent text-accent-foreground hover:bg-accent/90">Register</Button>
                    </Link>
                </template>
            </nav>
        </header>

        <main class="mx-auto flex w-full max-w-5xl flex-1 flex-col justify-center gap-8 px-6 py-12">
            <div class="max-w-2xl">
                <p class="diary-kicker">Private chamber workspace</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight md:text-5xl">
                    Hearings, clients, diary, and date reminders in one place.
                </h1>
                <p class="mt-4 max-w-xl text-base text-[#F7F1E3]/80">
                    Keep today’s cause list, case notes, fees, and next-date alerts together for chamber work on the web and phone.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <Link :href="page.props.auth.user ? dashboardUrl : login()">
                    <Button class="bg-accent text-accent-foreground hover:bg-accent/90">
                        {{ page.props.auth.user ? 'Open dashboard' : 'Enter chamber' }}
                    </Button>
                </Link>
            </div>
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-accent/30 bg-white/5 p-5">
                    <p class="font-medium text-accent">Calendar</p>
                    <p class="mt-2 text-sm text-[#F7F1E3]/80">See hearings and diary notes by date.</p>
                </div>
                <div class="rounded-2xl border border-accent/30 bg-white/5 p-5">
                    <p class="font-medium text-accent">Cases</p>
                    <p class="mt-2 text-sm text-[#F7F1E3]/80">Track clients, next dates, fees, and files.</p>
                </div>
                <div class="rounded-2xl border border-accent/30 bg-white/5 p-5">
                    <p class="font-medium text-accent">Reminders</p>
                    <p class="mt-2 text-sm text-[#F7F1E3]/80">Get date alerts for hearings and follow-ups.</p>
                </div>
            </div>
        </main>
    </div>
</template>
