<script module lang="ts">
    import { dashboard } from '@/routes';

    export const layout = {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    };
</script>

<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import { create } from '@/routes/document';

    let {
        stats = {
            totalProjects: 0,
            totalDocuments: 0,
            recentActivity: [],
        },
        docTypeCounts = [],
        recentDocuments = [],
        activeProject = null,
    } = $props();

    const docTypeIcons: Record<string, string> = {
        characters: '⚔️',
        locations: '🗺️',
        organizations: '🏛️',
        events: '⚡',
        items: '🗡️',
        chapters: '📖',
    };

    const docTypeColors: Record<
        string,
        { bg: string; text: string; border: string }
    > = {
        characters: {
            bg: 'bg-violet-950/40',
            text: 'text-violet-300',
            border: 'border-violet-800/50',
        },
        locations: {
            bg: 'bg-emerald-950/40',
            text: 'text-emerald-300',
            border: 'border-emerald-800/50',
        },
        organizations: {
            bg: 'bg-amber-950/40',
            text: 'text-amber-300',
            border: 'border-amber-800/50',
        },
        events: {
            bg: 'bg-rose-950/40',
            text: 'text-rose-300',
            border: 'border-rose-800/50',
        },
        items: {
            bg: 'bg-sky-950/40',
            text: 'text-sky-300',
            border: 'border-sky-800/50',
        },
        chapters: {
            bg: 'bg-orange-950/40',
            text: 'text-orange-300',
            border: 'border-orange-800/50',
        },
    };

    function getDocTypeColor(slug: string) {
        return (
            docTypeColors[slug] ?? {
                bg: 'bg-zinc-900',
                text: 'text-zinc-300',
                border: 'border-zinc-700',
            }
        );
    }

    function formatDate(dateString: string) {
        return new Date(dateString).toLocaleDateString('en-GB', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
        });
    }
</script>

<AppHead title="Dashboard" />

<div class="bg-zinc-950 text-zinc-100 font-[system-ui,sans-serif] p-4">
    <!-- Header -->
    <div class="mb-10">
        <div class="flex items-start justify-between flex-wrap gap-4">
            <div>
                <h1 class="text-3xl font-semibold tracking-tight text-zinc-50">
                    {activeProject ? activeProject.name : 'Your Worlds'}
                </h1>
                <p class="mt-1 text-zinc-500 text-sm">
                    {activeProject
                        ? `Working on ${activeProject.name} · ${activeProject.description ?? 'No description'}`
                        : 'Select a project to begin worldbuilding'}
                </p>
            </div>
            {#if activeProject}
                <span
                    class="inline-flex items-center gap-2 rounded-full border border-violet-700/60 bg-violet-950/50 px-4 py-1.5 text-xs text-violet-300 font-medium"
                >
                    <span
                        class="w-1.5 h-1.5 rounded-full bg-violet-400 animate-pulse"
                    ></span>
                    Active Project
                </span>
            {/if}
        </div>

        <!-- Thin accent line -->
        <div
            class="mt-6 h-px bg-linear-to-r from-violet-600/60 via-rose-600/30 to-transparent"
        ></div>
    </div>

    <!-- Top stat cards -->
    <div class="grid grid-cols-3 gap-3 mb-8">
        {#each [{ label: 'Projects', value: stats.totalProjects, sub: 'total worlds', accent: 'text-violet-400' }, { label: 'Documents', value: stats.totalDocuments, sub: 'pages written', accent: 'text-emerald-400' }, { label: 'This Week', value: stats.recentActivity?.length ?? 0, sub: 'edits made', accent: 'text-rose-400' }] as card, i (i)}
            <div class="rounded-xl border border-zinc-800 bg-zinc-900/60 p-4">
                <p class="text-xs text-zinc-500 uppercase tracking-widest mb-1">
                    {card.label}
                </p>
                <p class="text-3xl font-semibold {card.accent} tabular-nums">
                    {card.value}
                </p>
                <p class="text-xs text-zinc-600 mt-0.5">{card.sub}</p>
            </div>
        {/each}
    </div>

    <!-- Doc type breakdown -->
    <div class="mb-8">
        <h2
            class="text-xs font-medium text-zinc-500 uppercase tracking-widest mb-3"
        >
            {activeProject ? 'Document Breakdown' : 'Doc Types'}
        </h2>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2">
            {#each docTypeCounts.length ? docTypeCounts : [{ name: 'Characters', slug: 'characters', count: 0 }, { name: 'Locations', slug: 'locations', count: 0 }, { name: 'Organizations', slug: 'organizations', count: 0 }, { name: 'Events', slug: 'events', count: 0 }, { name: 'Items', slug: 'items', count: 0 }, { name: 'Chapters', slug: 'chapters', count: 0 }] as dt, i (i)}
                {@const colors = getDocTypeColor(dt.slug)}
                <div
                    class="rounded-xl border {colors.border} {colors.bg} p-4 flex flex-col gap-2"
                >
                    <span class="text-xl">{docTypeIcons[dt.slug] ?? '📄'}</span>
                    <p class="text-xs text-zinc-400">{dt.name}</p>
                    <p
                        class="text-2xl font-semibold {colors.text} tabular-nums"
                    >
                        {dt.count ?? 0}
                    </p>
                </div>
            {/each}
        </div>
    </div>

    <!-- Two column lower section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Recent documents (2/3 width) -->
        <div class="lg:col-span-2">
            <h2
                class="text-xs font-medium text-zinc-500 uppercase tracking-widest mb-3"
            >
                Recent Documents
            </h2>
            <div
                class="rounded-xl border border-zinc-800 bg-zinc-900/60 divide-y divide-zinc-800/80"
            >
                {#if recentDocuments.length === 0}
                    <div class="px-5 py-10 text-center text-zinc-600 text-sm">
                        No documents yet.
                        {activeProject
                            ? 'Start by creating a character or location.'
                            : 'Open a project to get started.'}
                    </div>
                {:else}
                    {#each recentDocuments as doc, i (i)}
                        {@const colors = getDocTypeColor(
                            doc.doc_type?.slug ?? '',
                        )}
                        <div
                            class="flex items-center gap-4 px-5 py-3.5 hover:bg-zinc-800/40 transition-colors cursor-pointer"
                        >
                            <span class="text-lg w-7 text-center"
                                >{docTypeIcons[doc.doc_type?.slug ?? ''] ??
                                    '📄'}</span
                            >
                            <div class="flex-1 min-w-0">
                                <p
                                    class="text-sm text-zinc-200 truncate font-medium"
                                >
                                    {doc.title ?? 'Untitled'}
                                </p>
                                <p class="text-xs text-zinc-500 mt-0.5">
                                    {doc.project?.name ?? '—'}
                                </p>
                            </div>
                            <span
                                class="shrink-0 rounded-full border {colors.border} {colors.bg} {colors.text} px-2.5 py-0.5 text-xs"
                            >
                                {doc.doc_type?.name ?? 'Unknown'}
                            </span>
                            <span
                                class="shrink-0 text-xs text-zinc-600 hidden sm:block"
                            >
                                {formatDate(doc.updated_at)}
                            </span>
                        </div>
                    {/each}
                {/if}
            </div>
        </div>

        <!-- Quick actions (1/3 width) -->
        <div>
            <h2
                class="text-xs font-medium text-zinc-500 uppercase tracking-widest mb-3"
            >
                Quick Actions
            </h2>
            <div
                class="rounded-xl border border-zinc-800 bg-zinc-900/60 divide-y divide-zinc-800/80"
            >
                {#each [{ label: 'New Character', slug: 'characters' }, { label: 'New Location', slug: 'locations' }, { label: 'New Chapter', slug: 'chapters' }, { label: 'New Event', slug: 'events' }, { label: 'Browse Projects', slug: null, href: '/projects' }] as action, i (i)}
                    <button
                        onclick={() =>
                            router.visit(action.href ?? create(action.slug!))}
                        class="flex items-center gap-3 px-5 py-3.5 hover:bg-zinc-800/40 transition-colors group w-full"
                    >
                        <span class="text-base w-6 text-center">
                            {action.slug
                                ? (docTypeIcons[action.slug] ?? '📄')
                                : '📁'}
                        </span>
                        <span
                            class="text-sm text-zinc-300 group-hover:text-zinc-100 transition-colors"
                        >
                            {action.label}
                        </span>
                        <span
                            class="ml-auto text-zinc-700 group-hover:text-zinc-500 transition-colors text-xs"
                            >→</span
                        >
                    </button>
                {/each}
            </div>

            <!-- Active project card -->
            {#if activeProject}
                <div
                    class="mt-4 rounded-xl border border-violet-800/40 bg-violet-950/30 p-4"
                >
                    <p
                        class="text-xs text-violet-500 uppercase tracking-widest mb-2"
                    >
                        Active World
                    </p>
                    <p class="text-sm font-medium text-violet-200">
                        {activeProject.name}
                    </p>
                    {#if activeProject.description}
                        <p class="text-xs text-zinc-500 mt-1 line-clamp-2">
                            {activeProject.description}
                        </p>
                    {/if}
                </div>
            {:else}
                <div
                    class="mt-4 rounded-xl border border-zinc-800 bg-zinc-900/40 p-4 text-center"
                >
                    <p class="text-xs text-zinc-600">No active project.</p>
                    <a
                        href="/projects"
                        class="text-xs text-violet-400 hover:text-violet-300 mt-1 inline-block"
                    >
                        Open one →
                    </a>
                </div>
            {/if}
        </div>
    </div>
</div>
