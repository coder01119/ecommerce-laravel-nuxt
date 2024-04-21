<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    data() {},
    methods: {},
};
</script>

<template>
    <router-link :to="`/order/${order.id}/edit`">
        <b-button variant="secondary">
            <i class="ri-pencil-fill align-middle me-1"></i>
            Edit
        </b-button>
    </router-link>
</template>
