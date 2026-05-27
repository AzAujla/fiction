<script module lang="ts">
    export const layout = {
        breadcrumbs: [
            {
                title: 'Documents',
                href: document.index(''),
            },
        ],
    };
</script>

<script lang="ts">
    import { page } from '@inertiajs/svelte';
    import document from '@/routes/document';

    layout.breadcrumbs = [
        {
            title: page.props.docType.name,
            href: document.index(page.props.docType.slug),
        },
    ];
</script>
