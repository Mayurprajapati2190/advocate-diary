<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import PendingInvitationsModal from '@/components/PendingInvitationsModal.vue';
import { Badge } from '@/components/ui/badge';
import { useDiaryUrls } from '@/composables/useDiaryUrls';
import { dashboard } from '@/routes';
import type { DashboardInvitation, Team } from '@/types';

type Hearing = {
    id: number;
    hearing_date: string;
    purpose?: string | null;
    court?: string | null;
    case?: { id: number; title: string; case_number: string } | null;
};

type Reminder = {
    id: number;
    title: string;
    remind_at: string;
    remind_at_label?: string;
    status?: string;
    case?: { title: string } | null;
};

defineProps<{
    pendingInvitations?: DashboardInvitation[];
    isAdmin?: boolean;
    stats?: {
        open_cases: number;
        clients: number;
        pending_reminders: number;
        unpaid_fees: number;
    };
    todayHearings?: Hearing[];
    upcomingHearings?: Hearing[];
    dueReminders?: Reminder[];
}>();

const { url } = useDiaryUrls();

defineOptions({
    layout: (props: { currentTeam?: Team | null }) => ({
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: props.currentTeam
                    ? dashboard(props.currentTeam.slug)
                    : '/',
            },
        ],
    }),
});
</script>

<template>
    <Head title="Dashboard" />

    <PendingInvitationsModal
        v-if="pendingInvitations && pendingInvitations.length > 0"
        :invitations="pendingInvitations"
    />

    <div class="flex h-full flex-1 flex-col gap-5 p-4 md:p-6">
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-3">
                <AppLogoIcon class="size-16" />
                <div>
                    <p class="diary-kicker">Chamber desk</p>
                    <h1 class="text-3xl font-semibold text-primary">Advocate Diary</h1>
                    <p class="text-sm text-muted-foreground">
                        Today’s hearings, due reminders, and unpaid fees.
                    </p>
                </div>
            </div>
            <Badge v-if="isAdmin" class="bg-accent text-accent-foreground">Platform admin</Badge>
        </div>

        <div class="grid gap-4 md:grid-cols-4">
            <Link :href="url('cases')" class="diary-stat">
                <div class="text-sm text-accent">Open cases</div>
                <div class="mt-1 text-3xl font-semibold">{{ stats?.open_cases ?? 0 }}</div>
            </Link>
            <Link :href="url('clients')" class="diary-stat">
                <div class="text-sm text-accent">Clients</div>
                <div class="mt-1 text-3xl font-semibold">{{ stats?.clients ?? 0 }}</div>
            </Link>
            <Link :href="url('reminders')" class="diary-stat">
                <div class="text-sm text-accent">Reminders</div>
                <div class="mt-1 text-3xl font-semibold">{{ stats?.pending_reminders ?? 0 }}</div>
            </Link>
            <Link :href="url('fees')" class="diary-stat">
                <div class="text-sm text-accent">Unpaid fees</div>
                <div class="mt-1 text-3xl font-semibold">₹{{ stats?.unpaid_fees ?? 0 }}</div>
            </Link>
        </div>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="diary-panel">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-medium text-primary">Today's hearings</h2>
                    <Link :href="url('hearings')" class="text-sm text-accent underline">View all</Link>
                </div>
                <div v-if="!todayHearings?.length" class="text-sm text-muted-foreground">No hearings today.</div>
                <div v-for="hearing in todayHearings" :key="hearing.id" class="border-t border-border py-3 first:border-t-0">
                    <div class="font-medium">{{ hearing.case?.title ?? 'Hearing' }}</div>
                    <div class="text-sm text-muted-foreground">
                        {{ hearing.purpose || 'Listed' }} · {{ hearing.court || 'Court' }}
                    </div>
                </div>
            </div>

            <div class="diary-panel">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-medium text-primary">Due reminders</h2>
                    <Link :href="url('reminders')" class="text-sm text-accent underline">Open</Link>
                </div>
                <div v-if="!dueReminders?.length" class="text-sm text-muted-foreground">No reminders due today.</div>
                <div v-for="reminder in dueReminders" :key="reminder.id" class="border-t border-border py-3 first:border-t-0">
                    <div class="font-medium">{{ reminder.title }}</div>
                    <div class="text-sm text-muted-foreground">
                        {{ reminder.remind_at_label || reminder.remind_at }} · {{ reminder.status }}
                    </div>
                </div>
            </div>

            <div class="diary-panel">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="font-medium text-primary">Upcoming hearings</h2>
                    <Link :href="url('calendar')" class="text-sm text-accent underline">Calendar</Link>
                </div>
                <div v-if="!upcomingHearings?.length" class="text-sm text-muted-foreground">No upcoming hearings.</div>
                <div v-for="hearing in upcomingHearings" :key="hearing.id" class="border-t border-border py-3 first:border-t-0">
                    <div class="font-medium">{{ hearing.case?.title ?? 'Hearing' }}</div>
                    <div class="text-sm text-muted-foreground">
                        {{ hearing.hearing_date }} · {{ hearing.purpose || 'Listed' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
