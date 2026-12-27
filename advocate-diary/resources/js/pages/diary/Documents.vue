<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type DocumentItem = {
    id: number;
    original_name: string;
    mime?: string | null;
    size?: number | null;
    case?: { title: string } | null;
};

defineProps<{
    documents: DocumentItem[];
    cases: { id: number; title: string; case_number: string }[];
}>();

const { url } = useDiaryUrls();

const remove = (id: number) => {
    if (confirm('Delete this document?')) {
        router.delete(url(`documents/${id}`));
    }
};
</script>

<template>
    <Head title="Documents" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Documents" description="Case files and uploads" />

        <Form
            :action="url('documents')"
            method="post"
            enctype="multipart/form-data"
            class="diary-panel grid gap-3 md:grid-cols-2"
        >
            <div class="grid gap-2">
                <Label>Case</Label>
                <select name="case_id" required class="h-9 rounded-md border px-3 text-sm">
                    <option value="">Select case</option>
                    <option v-for="item in cases" :key="item.id" :value="item.id">{{ item.title }}</option>
                </select>
            </div>
            <div class="grid gap-2">
                <Label>File</Label>
                <input name="file" type="file" required class="text-sm" />
            </div>
            <div>
                <Button type="submit">Upload</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <div v-for="document in documents" :key="document.id" class="diary-panel flex items-start justify-between gap-3">
                <div>
                    <a :href="url(`documents/${document.id}/download`)" class="font-medium underline">{{ document.original_name }}</a>
                    <div class="text-sm text-muted-foreground">{{ document.case?.title || 'Case' }}</div>
                </div>
                <Button variant="destructive" size="sm" @click="remove(document.id)">Delete</Button>
            </div>
            <p v-if="!documents.length" class="text-sm text-muted-foreground">No documents yet.</p>
        </div>
    </div>
</template>
