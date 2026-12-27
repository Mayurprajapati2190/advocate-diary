import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { Team } from '@/types';

export function useDiaryUrls() {
    const page = usePage();
    const slug = computed(
        () => (page.props.currentTeam as Team | null | undefined)?.slug ?? '',
    );

    const url = (path: string) => `/${slug.value}/${path.replace(/^\//, '')}`;

    return { slug, url };
}
