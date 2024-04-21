<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
};
</script>

<template>
    <b-card no-body v-if="order?.order_note">
        <b-card-header class="d-flex align-items-center gap-3">
            <b-card-title title-tag="h6" class="mb-0 flex-grow-1">
                Note
            </b-card-title>
        </b-card-header>
        <b-card-body>
            <p>{{ order?.order_note }}</p>
        </b-card-body>
    </b-card>
</template>
