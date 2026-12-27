<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type Fee = {
    id: number;
    case_id: number;
    amount: number;
    type: string;
    status: string;
    fee_date?: string | null;
    notes?: string | null;
    case?: { title: string } | null;
};

defineProps<{
    fees: Fee[];
    cases: { id: number; title: string; case_number: string }[];
    unpaidTotal: number;
}>();

const { url } = useDiaryUrls();

const remove = (id: number) => {
    if (confirm('Delete this fee?')) {
        router.delete(url(`fees/${id}`));
    }
};

const markPaid = (fee: Fee) => {
    router.put(url(`fees/${fee.id}`), {
        case_id: fee.case_id,
        amount: fee.amount,
        type: fee.type,
        status: 'paid',
        fee_date: fee.fee_date,
        notes: fee.notes,
    });
};
</script>

<template>
    <Head title="Fees" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Fees" :description="`Unpaid total ₹${unpaidTotal}`" />

        <Form :action="url('fees')" method="post" class="diary-panel grid gap-3 md:grid-cols-2">
            <div class="grid gap-2">
                <Label>Case</Label>
                <select name="case_id" required class="h-9 rounded-md border px-3 text-sm">
                    <option value="">Select case</option>
                    <option v-for="item in cases" :key="item.id" :value="item.id">{{ item.title }}</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Amount</Label>
                <Input name="amount" type="number" min="0" step="0.01" required />
            </div>
            <div class="grid gap-2">
                <Label>Type</Label>
                <Input name="type" value="fee" />
            </div>
            <div class="grid gap-2">
                <Label>Status</Label>
                <select name="status" class="h-9 rounded-md border px-3 text-sm">
                    <option value="unpaid">Unpaid</option>
                    <option value="paid">Paid</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>Date</Label>
                <Input name="fee_date" type="date" />
            </div>
            <div class="grid gap-2">
                <Label>Notes</Label>
                <Input name="notes" />
            </div>
            <div>
                <Button type="submit">Add fee</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <div v-for="fee in fees" :key="fee.id" class="diary-panel flex items-start justify-between gap-3">
                <div>
                    <div class="font-medium">₹{{ fee.amount }} · {{ fee.case?.title || 'Case' }}</div>
                    <div class="text-sm text-muted-foreground">{{ fee.status }} · {{ fee.type }} · {{ fee.fee_date || 'No date' }}</div>
                </div>
                <div class="flex gap-2">
                    <Button v-if="fee.status !== 'paid'" size="sm" variant="secondary" @click="markPaid(fee)">Mark paid</Button>
                    <Button variant="destructive" size="sm" @click="remove(fee.id)">Delete</Button>
                </div>
            </div>
            <p v-if="!fees.length" class="text-sm text-muted-foreground">No fees yet.</p>
        </div>
    </div>
</template>
