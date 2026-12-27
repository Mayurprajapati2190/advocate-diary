<script setup lang="ts">
import { Form, Head, Link, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type CaseFile = {
    id: number;
    case_number: string;
    title: string;
    court?: string | null;
    status: string;
    stage?: string | null;
    opposite_party?: string | null;
    next_date?: string | null;
    notes?: string | null;
    client?: { name: string } | null;
    hearings: { id: number; hearing_date: string; purpose?: string | null; result?: string | null }[];
    fees: { id: number; amount: number; status: string; notes?: string | null }[];
    documents: { id: number; original_name: string }[];
    diary_entries: { id: number; entry_date: string; title: string }[];
};

const props = defineProps<{ caseFile: CaseFile }>();
const { url } = useDiaryUrls();

const remove = () => {
    if (confirm('Delete this case?')) {
        router.delete(url(`cases/${props.caseFile.id}`));
    }
};
</script>

<template>
    <Head :title="caseFile.title" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div class="flex items-start justify-between gap-3">
            <Heading :title="caseFile.title" :description="`${caseFile.case_number} · ${caseFile.client?.name || 'No client'}`" />
            <Button variant="destructive" @click="remove">Delete case</Button>
        </div>

        <Form :action="url(`cases/${caseFile.id}`)" method="post" class="diary-panel grid gap-3 md:grid-cols-2">
            <input type="hidden" name="_method" value="put" />
            <div class="grid gap-2">
                <Label>Title</Label>
                <Input name="title" :default-value="caseFile.title" required />
            </div>
            <div class="grid gap-2">
                <Label>Case number</Label>
                <Input name="case_number" :default-value="caseFile.case_number" required />
            </div>
            <div class="grid gap-2">
                <Label>Court</Label>
                <Input name="court" :default-value="caseFile.court ?? ''" />
            </div>
            <div class="grid gap-2">
                <Label>Stage</Label>
                <Input name="stage" :default-value="caseFile.stage ?? ''" />
            </div>
            <div class="grid gap-2">
                <Label>Status</Label>
                <select name="status" class="h-9 rounded-md border px-3 text-sm" :value="caseFile.status">
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Next date</Label>
                <Input name="next_date" type="date" :default-value="caseFile.next_date ?? ''" />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label>Notes</Label>
                <Input name="notes" :default-value="caseFile.notes ?? ''" />
            </div>
            <div>
                <Button type="submit">Save case</Button>
            </div>
        </Form>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Hearings</h2>
                <div v-for="hearing in caseFile.hearings" :key="hearing.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ hearing.hearing_date }} · {{ hearing.purpose || 'Listed' }} · {{ hearing.result || 'Pending' }}
                </div>
                <p v-if="!caseFile.hearings.length" class="text-sm text-muted-foreground">No hearings.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Fees</h2>
                <div v-for="fee in caseFile.fees" :key="fee.id" class="border-t py-2 text-sm first:border-t-0">
                    ₹{{ fee.amount }} · {{ fee.status }} · {{ fee.notes || 'Fee' }}
                </div>
                <p v-if="!caseFile.fees.length" class="text-sm text-muted-foreground">No fees.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Documents</h2>
                <div v-for="document in caseFile.documents" :key="document.id" class="border-t py-2 text-sm first:border-t-0">
                    <a :href="url(`documents/${document.id}/download`)" class="underline">{{ document.original_name }}</a>
                </div>
                <p v-if="!caseFile.documents.length" class="text-sm text-muted-foreground">No documents.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Diary</h2>
                <div v-for="entry in caseFile.diary_entries" :key="entry.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ entry.entry_date }} · {{ entry.title }}
                </div>
                <p v-if="!caseFile.diary_entries.length" class="text-sm text-muted-foreground">No diary entries.</p>
            </div>
        </div>

        <Link :href="url('cases')" class="text-sm underline">Back to cases</Link>
    </div>
</template>
