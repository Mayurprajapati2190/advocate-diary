<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

const props = defineProps<{
    q: string;
    results: {
        cases: { id: number; title: string; case_number: string }[];
        clients: { id: number; name: string; phone?: string | null }[];
        diary: { id: number; title: string; entry_date: string }[];
    };
}>();

const { url } = useDiaryUrls();
const q = ref(props.q);

const search = () => {
    router.get(url('search'), { q: q.value });
};
</script>

<template>
    <Head title="Search" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Search" description="Find cases, clients, and diary notes" />

        <form class="flex gap-2" @submit.prevent="search">
            <Input v-model="q" placeholder="Search chamber records" />
            <Button type="submit">Search</Button>
        </form>

        <div class="grid gap-4 lg:grid-cols-3">
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Cases</h2>
                <Link
                    v-for="item in results.cases"
                    :key="item.id"
                    :href="url(`cases/${item.id}`)"
                    class="block border-t py-2 text-sm first:border-t-0"
                >
                    {{ item.title }} · {{ item.case_number }}
                </Link>
                <p v-if="!results.cases.length" class="text-sm text-muted-foreground">No cases.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Clients</h2>
                <div v-for="item in results.clients" :key="item.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ item.name }} · {{ item.phone || 'No phone' }}
                </div>
                <p v-if="!results.clients.length" class="text-sm text-muted-foreground">No clients.</p>
            </div>
            <div class="diary-panel">
                <h2 class="mb-3 font-medium text-primary">Diary</h2>
                <div v-for="item in results.diary" :key="item.id" class="border-t py-2 text-sm first:border-t-0">
                    {{ item.entry_date }} · {{ item.title }}
                </div>
                <p v-if="!results.diary.length" class="text-sm text-muted-foreground">No diary entries.</p>
            </div>
        </div>
    </div>
</template>
