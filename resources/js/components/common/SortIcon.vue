<script>
export default {
    props: {
        sort_by: {
            type: String,
            required: true,
        },
        sort_by_value: {
            type: String,
            required: true,
        },
        field: {
            type: String,
            required: true,
        },
    },
};
</script>

<template>
    <i
        v-show="sort_by === field && sort_by_value === 'asc'"
        class="ph ph-arrow-down"
    ></i>
    <i
        v-show="sort_by === field && sort_by_value === 'desc'"
        class="ph ph-arrow-up"
    ></i>
</template>
