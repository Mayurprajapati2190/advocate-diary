<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

const props = defineProps<{
    month: string;
    hearings: { id: number; hearing_date: string; purpose?: string | null; case?: { title: string } | null }[];
    diary: { id: number; entry_date: string; title: string }[];
}>();

const { url } = useDiaryUrls();

const changeMonth = (event: Event) => {
    const value = (event.target as HTMLInputElement).value;
    router.get(url('calendar'), { month: value });
};
</script>

<template>
    <Head title="Calendar" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Calendar" description="Hearings and diary notes for the month" />

        <div class="flex items-center gap-2">
            <Input :model-value="month" type="month" @change="changeMonth" />
            <Button variant="secondary" @click="router.get(url('calendar'))">This month</Button>
        </div>

        <div class="grid gap-4 lg:grid-cols-2">
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Hearings</h2>
                <div v-for="hearing in hearings" :key="hearing.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ hearing.hearing_date }} · {{ hearing.case?.title || 'Case' }} · {{ hearing.purpose || 'Listed' }}
                </div>
                <p v-if="!hearings.length" class="text-sm text-muted-foreground">No hearings this month.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Diary</h2>
                <div v-for="entry in diary" :key="entry.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ entry.entry_date }} · {{ entry.title }}
                </div>
                <p v-if="!diary.length" class="text-sm text-muted-foreground">No diary entries this month.</p>
            </div>
        </div>
    </div>
</template>
