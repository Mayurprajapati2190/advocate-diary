<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type Hearing = {
    id: number;
    hearing_date: string;
    court?: string | null;
    purpose?: string | null;
    result?: string | null;
    next_date?: string | null;
    case?: { title: string; case_number: string } | null;
};

defineProps<{
    hearings: Hearing[];
    cases: { id: number; title: string; case_number: string }[];
}>();

const { url } = useDiaryUrls();

const remove = (id: number) => {
    if (confirm('Delete this hearing?')) {
        router.delete(url(`hearings/${id}`));
    }
};
</script>

<template>
    <Head title="Hearings" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Hearings" description="Court dates and next listings" />

        <Form :action="url('hearings')" method="post" class="diary-panel grid gap-3 md:grid-cols-2">
            <div class="grid gap-2">
                <Label>Case</Label>
                <select name="case_id" required class="h-9 rounded-md border px-3 text-sm">
                    <option value="">Select case</option>
                    <option v-for="item in cases" :key="item.id" :value="item.id">{{ item.title }} ({{ item.case_number }})</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Hearing date</Label>
                <Input name="hearing_date" type="date" required />
            </div>
            <div class="grid gap-2">
                <Label>Court</Label>
                <Input name="court" />
            </div>
            <div class="grid gap-2">
                <Label>Purpose</Label>
                <Input name="purpose" />
            </div>
            <div class="grid gap-2">
                <Label>Result</Label>
                <Input name="result" />
            </div>
            <div class="grid gap-2">
                <Label>Next date</Label>
                <Input name="next_date" type="date" />
            </div>
            <div>
                <Button type="submit">Add hearing</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <div v-for="hearing in hearings" :key="hearing.id" class="diary-panel flex items-start justify-between gap-3">
                <div>
                    <div class="font-medium">{{ hearing.case?.title || 'Hearing' }}</div>
                    <div class="text-sm text-muted-foreground">
                        {{ hearing.hearing_date }} · {{ hearing.purpose || 'Listed' }} · {{ hearing.court || 'Court' }}
                    </div>
                </div>
                <Button variant="destructive" size="sm" @click="remove(hearing.id)">Delete</Button>
            </div>
            <p v-if="!hearings.length" class="text-sm text-muted-foreground">No hearings yet.</p>
        </div>
    </div>
</template>
