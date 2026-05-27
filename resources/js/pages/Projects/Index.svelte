<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            {
                title: 'Projects',
                href: index(),
            },
        ],
    };
</script>

<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import { create, index, show } from '@/routes/projects';
    let { projects } = $props();

    function goToPage(url: string) {
        if (!url) {
            return;
        }

        router.visit(url, {
            preserveScroll: true,
            preserveState: true,
        });
    }
</script>

<AppHead title="Projects" />

<div class="p-4">
    <div class="flex items-center justify-between gap-6">
        {@render pagination(projects)}

        <button
            class="bg-blue-500 py-1 px-4 rounded shadow border border-bg-blue-700 hover:bg-blue-700"
            onclick={() => router.visit(create())}
        >
            Create Project
        </button>
    </div>

    <div
        class="my-6 grid gap-4 grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5"
    >
        {#each projects.data as project (project.id)}
            <button
                onclick={() => goToPage(show(project.id).url)}
                class="rounded-lg border p-4 bg-neutral-950 hover:bg-neutral-800 hover:shadow-md hover:shadow-neutral-950/50 hover:scale-110 relative"
            >
                <div class="relative overflow-hidden">
                    <!-- The Image -->
                    <img
                        src="https://picsum.photos/400/200"
                        alt="Landscape"
                        class="h-full w-full object-cover"
                    />

                    <!-- The Downward Gradient Overlay -->
                    <!-- bg-gradient-to-b flows from top (from) to bottom (to) -->
                    <div
                        class="absolute inset-0 bg-linear-to-b from-transparent to-neutral-950"
                    ></div>
                </div>
                <h2 class="font-semibold">{project.name}</h2>
                <div class="opacity-75 text-xs">
                    Created by {project.user.name}
                </div>
            </button>
        {/each}
    </div>

    <div class="flex items-center justify-end gap-6">
        {@render pagination(projects)}
    </div>
</div>

{#snippet pagination(projects: any)}
    <div class="flex items-center justify-between">
        <p class="text-muted-foreground text-sm">
            Showing {projects.from ?? 0}–{projects.to ?? 0} of {projects.total}
        </p>

        <div class="flex gap-2">
            {#each projects.links as link, i (i)}
                <Button
                    variant={link.active ? 'default' : 'outline'}
                    disabled={!link.url}
                    onclick={() => goToPage(link.url)}
                >
                    <!-- eslint-disable-next-line svelte/no-at-html-tags -->
                    {@html link.label}
                </Button>
            {/each}
        </div>
    </div>
{/snippet}
