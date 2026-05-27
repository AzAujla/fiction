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
    import { Form, page, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import InputError from '@/components/InputError.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';
    import {
        index,
        show,
        store,
        update,
        edit,
        switchMethod,
        create,
    } from '@/routes/projects';
    let { project, readonly } = $props();

    // svelte-ignore state_referenced_locally
    if (layout.breadcrumbs.length === 1) {
        layout.breadcrumbs.push({
            title: project.name ?? 'New Project',
            href: readonly
                ? show(project)
                : project.id
                  ? edit(project)
                  : create(),
        });
    }
</script>

<AppHead title={project.name + ' Project'} />

<div class="p-8">
    {#if project.id}
        <div class="opacity-75 text-xs mb-4">
            Created by {project.user.name}
        </div>
    {/if}

    {#if readonly}
        <div class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="name">Project Name</Label>
                    <Input
                        id="name"
                        type="text"
                        name="name"
                        required
                        readonly
                        autocomplete="name"
                        value={project.name}
                    />
                </div>
            </div>
            <div class="flex items-center gap-4 mt-4">
                <button
                    onclick={() => router.visit(edit(project))}
                    class="bg-blue-500 py-1 px-4 rounded shadow border border-bg-blue-700 hover:bg-blue-700"
                    >Edit</button
                >
                <button
                    onclick={async () => {
                        router.put(
                            switchMethod(project),
                            {},
                            {
                                onFinish: () => {
                                    window.location.reload();
                                },
                            },
                        );
                    }}
                    class="bg-purple-500 py-1 px-4 rounded shadow border border-bg-purple-700 hover:bg-purple-700"
                >
                    {page.props.current_project &&
                    page.props.current_project.id == project.id
                        ? 'Close Project'
                        : 'Open Project'}
                </button>
                <button
                    onclick={() => router.visit(index())}
                    class="py-1 px-4 rounded shadow border border-bg-neutral-700 hover:bg-neutral-700"
                    >Back</button
                >
            </div>
        </div>
    {:else}
        <Form
            {...project.id ? update.form(project) : store.form()}
            class="flex flex-col gap-6"
        >
            {#snippet children({ errors, processing })}
                <div class="grid gap-6">
                    <div class="grid gap-2">
                        <Label for="name">Project Name</Label>
                        <Input
                            id="name"
                            type="text"
                            name="name"
                            required
                            disabled={processing}
                            autocomplete="name"
                            value={project.name ?? ''}
                        />
                        <InputError message={errors.name} />
                    </div>
                </div>

                <div class="flex items-center gap-4 mt-4">
                    <button
                        class="bg-blue-500 py-1 px-4 rounded shadow border border-bg-blue-700 hover:bg-blue-700"
                    >
                        {project.id ? 'Save Changes' : 'Create Project'}
                    </button>
                    <button
                        type="button"
                        onclick={() =>
                            router.visit(project.id ? show(project) : index())}
                        class="py-1 px-4 rounded shadow border border-bg-neutral-700 hover:bg-neutral-700"
                        >Back</button
                    >
                </div>
            {/snippet}
        </Form>
    {/if}
</div>
