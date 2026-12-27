<script setup lang="ts">
import type { HTMLAttributes } from 'vue';

defineOptions({
    inheritAttrs: false,
});

type Props = {
    className?: HTMLAttributes['class'];
};

defineProps<Props>();
</script>

<template>
    <svg
        xmlns="http://www.w3.org/2000/svg"
        viewBox="0 0 64 64"
        fill="none"
        :class="className"
        v-bind="$attrs"
        aria-hidden="true"
    >
        <rect width="64" height="64" rx="16" fill="#0B1F3A" />
        <circle cx="32" cy="32" r="24.5" stroke="#C9A227" stroke-width="2" />
        <circle cx="32" cy="15.5" r="2.6" fill="#E8D48B" />
        <rect x="30.6" y="17.5" width="2.8" height="24" rx="1.4" fill="#C9A227" />
        <rect x="13" y="20.2" width="38" height="2.8" rx="1.4" fill="#C9A227" />
        <path
            d="M18 23.2 13.8 33.4"
            stroke="#E8D48B"
            stroke-width="1.5"
            stroke-linecap="round"
        />
        <path
            d="M18 23.2 22.2 33.4"
            stroke="#E8D48B"
            stroke-width="1.5"
            stroke-linecap="round"
        />
        <path d="M12.2 33.4c1.7 4.2 9.9 4.2 11.6 0" fill="#C9A227" />
        <path
            d="M46 23.2 41.8 33.4"
            stroke="#E8D48B"
            stroke-width="1.5"
            stroke-linecap="round"
        />
        <path
            d="M46 23.2 50.2 33.4"
            stroke="#E8D48B"
            stroke-width="1.5"
            stroke-linecap="round"
        />
        <path d="M40.2 33.4c1.7 4.2 9.9 4.2 11.6 0" fill="#C9A227" />
        <rect x="24.5" y="41.2" width="15" height="2.4" rx="1.2" fill="#C9A227" />
        <path
            d="M18.5 46.2h12.2c.8 0 1.4.6 1.4 1.4v7.2H19.9c-.8 0-1.4-.6-1.4-1.4v-7.2Z"
            fill="#F7F1E3"
        />
        <path
            d="M45.5 46.2H33.3c-.8 0-1.4.6-1.4 1.4v7.2h12.2c.8 0 1.4-.6 1.4-1.4v-7.2Z"
            fill="#FFFBF4"
        />
        <path d="M32 47.6v7.2" stroke="#C9A227" stroke-width="1.4" />
    </svg>
</template>
