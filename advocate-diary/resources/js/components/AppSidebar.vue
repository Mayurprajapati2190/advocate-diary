<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import {
    Bell,
    BookOpen,
    Briefcase,
    CalendarDays,
    FileText,
    IndianRupee,
    LayoutGrid,
    Scale,
    Search,
    Users,
} from '@lucide/vue';
import { computed } from 'vue';
import AppLogo from '@/components/AppLogo.vue';
import NavFooter from '@/components/NavFooter.vue';
import NavMain from '@/components/NavMain.vue';
import NavUser from '@/components/NavUser.vue';
import TeamSwitcher from '@/components/TeamSwitcher.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useDiaryUrls } from '@/composables/useDiaryUrls';
import { dashboard } from '@/routes';
import type { NavItem } from '@/types';

const page = usePage();
const { url } = useDiaryUrls();

const dashboardUrl = computed(() =>
    page.props.currentTeam ? dashboard(page.props.currentTeam.slug).url : '/',
);

const mainNavItems = computed<NavItem[]>(() => [
    { title: 'Dashboard', href: dashboardUrl.value, icon: LayoutGrid },
    { title: 'Calendar', href: url('calendar'), icon: CalendarDays },
    { title: 'Clients', href: url('clients'), icon: Users },
    { title: 'Cases', href: url('cases'), icon: Briefcase },
    { title: 'Hearings', href: url('hearings'), icon: Scale },
    { title: 'Diary', href: url('diary'), icon: BookOpen },
    { title: 'Fees', href: url('fees'), icon: IndianRupee },
    { title: 'Documents', href: url('documents'), icon: FileText },
    { title: 'Reminders', href: url('reminders'), icon: Bell },
    { title: 'Search', href: url('search'), icon: Search },
]);

const footerNavItems: NavItem[] = [];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="dashboardUrl">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
            <SidebarMenu>
                <SidebarMenuItem>
                    <TeamSwitcher />
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <NavMain :items="mainNavItems" />
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
