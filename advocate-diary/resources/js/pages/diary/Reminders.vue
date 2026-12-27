<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { onMounted } from 'vue';
import Heading from '@/components/Heading.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type Reminder = {
    id: number;
    title: string;
    remind_at: string;
    remind_at_label?: string;
    status?: string;
    done: boolean;
    case_id?: number | null;
    case?: { title: string } | null;
};

const props = defineProps<{
    reminders: Reminder[];
    groups: {
        overdue: Reminder[];
        today: Reminder[];
        upcoming: Reminder[];
        done: Reminder[];
    };
    cases: { id: number; title: string; case_number: string }[];
}>();

const { url } = useDiaryUrls();

const remove = (id: number) => {
    if (confirm('Delete this reminder?')) {
        router.delete(url(`reminders/${id}`));
    }
};

const toggle = (reminder: Reminder) => {
    router.put(url(`reminders/${reminder.id}`), {
        title: reminder.title,
        remind_at: reminder.remind_at,
        case_id: reminder.case_id,
        done: !reminder.done,
    });
};

const statusClass = (status?: string) => {
    if (status === 'overdue') return 'bg-destructive text-destructive-foreground';
    if (status === 'today') return 'bg-accent text-accent-foreground';
    if (status === 'done') return 'bg-secondary text-secondary-foreground';
    return 'bg-primary text-primary-foreground';
};

onMounted(() => {
    if (!('Notification' in window)) {
        return;
    }

    const due = [...(props.groups?.overdue ?? []), ...(props.groups?.today ?? [])];
    if (!due.length) {
        return;
    }

    const notify = () => {
        due.slice(0, 3).forEach((reminder) => {
            new Notification(reminder.title, {
                body: `${reminder.remind_at_label || reminder.remind_at} · ${reminder.case?.title || 'Chamber reminder'}`,
            });
        });
    };

    if (Notification.permission === 'granted') {
        notify();
    } else if (Notification.permission !== 'denied') {
        Notification.requestPermission().then((permission) => {
            if (permission === 'granted') {
                notify();
            }
        });
    }
});
</script>

<template>
    <Head title="Reminders" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Reminders" description="Date alerts for hearings, next dates, and chamber follow-ups" />

        <Form :action="url('reminders')" method="post" class="diary-panel grid gap-3 md:grid-cols-2">
            <div class="grid gap-2 md:col-span-2">
                <Label>Title</Label>
                <Input name="title" required />
            </div>
            <div class="grid gap-2">
                <Label>Remind at</Label>
                <Input name="remind_at" type="datetime-local" required />
            </div>
            <div class="grid gap-2">
                <Label>Case</Label>
                <select name="case_id" class="h-9 rounded-md border border-input bg-card px-3 text-sm">
                    <option value="">No case</option>
                    <option v-for="item in cases" :key="item.id" :value="item.id">{{ item.title }}</option>
                </select>
            </div>
            <div>
                <Button type="submit">Add reminder</Button>
            </div>
        </Form>

        <div v-for="section in [
            { key: 'overdue', title: 'Overdue', items: groups.overdue },
            { key: 'today', title: 'Today', items: groups.today },
            { key: 'upcoming', title: 'Upcoming', items: groups.upcoming },
            { key: 'done', title: 'Done', items: groups.done },
        ]" :key="section.key" class="diary-panel">
            <h2 class="mb-3 font-medium text-primary">{{ section.title }}</h2>
            <div v-for="reminder in section.items" :key="reminder.id" class="flex items-start justify-between gap-3 border-t border-border py-3 first:border-t-0">
                <div>
                    <div class="flex items-center gap-2">
                        <div class="font-medium">{{ reminder.title }}</div>
                        <Badge :class="statusClass(reminder.status)">{{ reminder.status }}</Badge>
                    </div>
                    <div class="text-sm text-muted-foreground">
                        {{ reminder.remind_at_label || reminder.remind_at }} · {{ reminder.case?.title || 'General' }}
                    </div>
                </div>
                <div class="flex gap-2">
                    <Button size="sm" variant="secondary" @click="toggle(reminder)">
                        {{ reminder.done ? 'Mark pending' : 'Mark done' }}
                    </Button>
                    <Button variant="destructive" size="sm" @click="remove(reminder.id)">Delete</Button>
                </div>
            </div>
            <p v-if="!section.items.length" class="text-sm text-muted-foreground">None.</p>
        </div>
    </div>
</template>
