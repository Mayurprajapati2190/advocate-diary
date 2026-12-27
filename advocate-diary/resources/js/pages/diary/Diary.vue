<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type Entry = {
    id: number;
    entry_date: string;
    title: string;
    body?: string | null;
    case?: { title: string } | null;
};

const props = defineProps<{
    entries: Entry[];
    cases: { id: number; title: string; case_number: string }[];
    filters: { date: string };
}>();

const { url } = useDiaryUrls();
const date = ref(props.filters.date);

const remove = (id: number) => {
    if (confirm('Delete this diary entry?')) {
        router.delete(url(`diary/${id}`));
    }
};
</script>

<template>
    <Head title="Diary" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Daily diary" description="Notes, preparation, and chamber work" />

        <form class="flex gap-2" @submit.prevent="router.get(url('diary'), { date: date.value })">
            <Input v-model="date" type="date" />
            <Button type="submit" variant="secondary">Filter</Button>
        </form>

        <Form :action="url('diary')" method="post" class="diary-panel grid gap-3 md:grid-cols-2">
            <div class="grid gap-2">
                <Label>Date</Label>
                <Input name="entry_date" type="date" required />
            </div>
            <div class="grid gap-2">
                <Label>Case</Label>
                <select name="case_id" class="h-9 rounded-md border px-3 text-sm">
                    <option value="">No case</option>
                    <option v-for="item in cases" :key="item.id" :value="item.id">{{ item.title }}</option>
                </select>
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label>Title</Label>
                <Input name="title" required />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label>Notes</Label>
                <Input name="body" />
            </div>
            <div>
                <Button type="submit">Add entry</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <div v-for="entry in entries" :key="entry.id" class="diary-panel flex items-start justify-between gap-3">
                <div>
                    <div class="font-medium">{{ entry.title }}</div>
                    <div class="text-sm text-muted-foreground">
                        {{ entry.entry_date }} · {{ entry.case?.title || 'General' }}
                    </div>
                    <p v-if="entry.body" class="mt-1 text-sm">{{ entry.body }}</p>
                </div>
                <Button variant="destructive" size="sm" @click="remove(entry.id)">Delete</Button>
            </div>
            <p v-if="!entries.length" class="text-sm text-muted-foreground">No diary entries yet.</p>
        </div>
    </div>
</template>
