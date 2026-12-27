<script setup lang="ts">
import { Form, Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import Heading from '@/components/Heading.vue';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useDiaryUrls } from '@/composables/useDiaryUrls';

type Client = {
    id: number;
    name: string;
    phone?: string | null;
    address?: string | null;
    notes?: string | null;
    cases_count?: number;
};

const props = defineProps<{
    clients: Client[];
    filters: { q: string };
}>();

const { url } = useDiaryUrls();
const q = ref(props.filters.q);

const remove = (id: number) => {
    if (confirm('Delete this client?')) {
        router.delete(url(`clients/${id}`));
    }
};
</script>

<template>
    <Head title="Clients" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Heading title="Clients" description="Chamber clients and contact details" />

        <form method="get" class="flex gap-2" @submit.prevent="router.get(url('clients'), { q: q.value })">
            <Input v-model="q" placeholder="Search clients" />
            <Button type="submit" variant="secondary">Search</Button>
        </form>

        <Form :action="url('clients')" method="post" class="diary-panel grid gap-3 md:grid-cols-2" v-slot="{ errors }">
            <div class="grid gap-2">
                <Label for="name">Name</Label>
                <Input id="name" name="name" required />
                <InputError :message="errors.name" />
            </div>
            <div class="grid gap-2">
                <Label for="phone">Phone</Label>
                <Input id="phone" name="phone" />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label for="address">Address</Label>
                <Input id="address" name="address" />
            </div>
            <div class="grid gap-2 md:col-span-2">
                <Label for="notes">Notes</Label>
                <Input id="notes" name="notes" />
            </div>
            <div>
                <Button type="submit">Add client</Button>
            </div>
        </Form>

        <div class="space-y-3">
            <div v-for="client in clients" :key="client.id" class="diary-panel">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <div class="font-medium">{{ client.name }}</div>
                        <div class="text-sm text-muted-foreground">
                            {{ client.phone || 'No phone' }} · {{ client.cases_count ?? 0 }} cases
                        </div>
                        <div v-if="client.address" class="text-sm">{{ client.address }}</div>
                    </div>
                    <Button variant="destructive" size="sm" @click="remove(client.id)">Delete</Button>
                </div>
            </div>
            <p v-if="!clients.length" class="text-sm text-muted-foreground">No clients yet.</p>
        </div>
    </div>
</template>
