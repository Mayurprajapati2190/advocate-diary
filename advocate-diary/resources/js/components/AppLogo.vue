<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';

const name = usePage().props.name;
</script>

<template>
    <AppLogoIcon class="size-9 shrink-0" />
    <div class="ml-1 grid flex-1 text-left text-sm">
        <span class="mb-0.5 truncate leading-tight font-semibold text-sidebar-foreground">
            {{ name }}
        </span>
        <span class="truncate text-[11px] tracking-[0.16em] text-sidebar-primary uppercase">
            Chamber diary
        </span>
    </div>
</template>
