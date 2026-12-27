<script setup lang="ts">
import { Form, Head, Link, router } from '@inertiajs/vue3';
import { reactive } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type CaseItem = {
    id: number;
    case_number: string;
    title: string;
    court?: string | null;
    status: string;
    next_date?: string | null;
    client?: { name: string } | null;
};

const props = defineProps<{
    cases: CaseItem[];
    clients: { id: number; name: string }[];
    filters: { q: string; status: string };
}>();

const { url } = useDiaryUrls();
const filters = reactive({ ...props.filters });
</script>

<template>
    <Head title="Cases" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Cases" description="Open and closed chamber matters" />

        <form class="grid gap-2 md:grid-cols-3" @submit.prevent="router.get(url('cases'), filters)">
            <Input v-model="filters.q" placeholder="Search cases" />
            <select v-model="filters.status" class="h-9 rounded-md border px-3 text-sm">
                <option value="">All statuses</option>
                <option value="open">Open</option>
                <option value="closed">Closed</option>
            </select>
            <Button type="submit" variant="secondary">Filter</Button>
        </form>

        <Form :action="url('cases')" method="post" class="diary-panel grid gap-3 md:grid-cols-2" v-slot="{ errors }">
            <div class="grid gap-2">
                <Label>Client</Label>
                <select name="client_id" class="h-9 rounded-md border px-3 text-sm">
                    <option value="">No client</option>
                    <option v-for="client in clients" :key="client.id" :value="client.id">{{ client.name }}</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Case number</Label>
                <Input name="case_number" required />
                <InputError :message="errors.case_number" />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label>Title</Label>
                <Input name="title" required />
                <InputError :message="errors.title" />
            </div>
            <div class="grid gap-2">
                <Label>Court</Label>
                <Input name="court" />
            </div>
            <div class="grid gap-2">
                <Label>Opposite party</Label>
                <Input name="opposite_party" />
            </div>
            <div class="grid gap-2">
                <Label>Type</Label>
                <Input name="case_type" />
            </div>
            <div class="grid gap-2">
                <Label>Stage</Label>
                <Input name="stage" />
            </div>
            <div class="grid gap-2">
                <Label>Filing date</Label>
                <Input name="filing_date" type="date" />
            </div>
            <div class="grid gap-2">
                <Label>Next date</Label>
                <Input name="next_date" type="date" />
            </div>
            <input type="hidden" name="status" value="open" />
            <div>
                <Button type="submit">Add case</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <Link
                v-for="item in cases"
                :key="item.id"
                :href="url(`cases/${item.id}`)"
                class="diary-panel block hover:bg-muted/40"
            >
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <div class="font-medium">{{ item.title }}</div>
                        <div class="text-sm text-muted-foreground">
                            {{ item.case_number }} · {{ item.client?.name || 'No client' }} · {{ item.court || 'Court' }}
                        </div>
                    </div>
                    <Badge variant="secondary">{{ item.status }}</Badge>
                </div>
            </Link>
            <p v-if="!cases.length" class="text-sm text-muted-foreground">No cases yet.</p>
        </div>
    </div>
</template>
