<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import { Contact, Earth, Swords, Tickets, Users } from 'lucide-svelte';
    import BookOpen from 'lucide-svelte/icons/book-open';
    import FolderGit2 from 'lucide-svelte/icons/folder-git-2';
    import LayoutGrid from 'lucide-svelte/icons/layout-grid';
    import type { Snippet } from 'svelte';
    import AppLogo from '@/components/AppLogo.svelte';
    import NavFooter from '@/components/NavFooter.svelte';
    import NavMain from '@/components/NavMain.svelte';
    import NavUser from '@/components/NavUser.svelte';
    import {
        Sidebar,
        SidebarContent,
        SidebarFooter,
        SidebarHeader,
        SidebarMenu,
        SidebarMenuButton,
        SidebarMenuItem,
    } from '@/components/ui/sidebar';
    import { toUrl } from '@/lib/utils';
    import { dashboard } from '@/routes';
    import document from '@/routes/document';
    import projects from '@/routes/projects';
    import type { NavItem } from '@/types';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

    const docTypesMenu: NavItem[] = [
        {
            title: 'Characters',
            href: document.index('characters'),
            icon: Contact,
        },
        {
            title: 'Locations',
            href: document.index('locations'),
            icon: Earth,
        },
        {
            title: 'Organizations',
            href: document.index('organizations'),
            icon: Users,
        },
        {
            title: 'Events',
            href: document.index('events'),
            icon: Tickets,
        },
        {
            title: 'Items',
            href: document.index('items'),
            icon: Swords,
        },
        {
            title: 'Chapters',
            href: document.index('chapters'),
            icon: BookOpen,
        },
    ];

    const mainNavItems: NavItem[] = $derived(
        (
            [
                {
                    title: 'Dashboard',
                    href: dashboard(),
                    icon: LayoutGrid,
                },
                {
                    title: 'Projects',
                    href: projects.index(),
                    icon: FolderGit2,
                },
            ] as NavItem[]
        ).concat(page.props.current_project ? docTypesMenu : []),
    );

    const footerNavItems: NavItem[] = page.props.current_project
        ? [
              {
                  title: page.props.current_project.name,
                  href: projects.show(page.props.current_project),
                  icon: BookOpen,
              },
          ]
        : [];
</script>

<Sidebar collapsible="icon" variant="inset">
    <SidebarHeader>
        <SidebarMenu>
            <SidebarMenuItem>
                <SidebarMenuButton size="lg" asChild>
                    {#snippet children(props)}
                        <Link
                            {...props}
                            href={toUrl(dashboard())}
                            class={props.class}
                        >
                            <AppLogo />
                        </Link>
                    {/snippet}
                </SidebarMenuButton>
            </SidebarMenuItem>
        </SidebarMenu>
    </SidebarHeader>

    <SidebarContent>
        <NavMain items={mainNavItems} />
    </SidebarContent>

    <SidebarFooter>
        <NavFooter items={footerNavItems} />
        <NavUser />
    </SidebarFooter>
</Sidebar>
{@render children?.()}
