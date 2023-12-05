<script>
export default {
    props: ["currentTab", "switchTab"],
    data() {
        return {
            product_id: null,
        };
    },
    async mounted() {
        this.product_id = this.$route.params.product_id;
    },
    setup() {},
    computed: {},
    watch: {},
    methods: {},
    components: {},
};
</script>

<template>
    <div class="sticky-side-div">
        <div
            class="tab"
            :class="{ active: currentTab == 'information' }"
            @click="switchTab('information')"
        >
            <i class="ph-house"></i>
            <p class="m-0 p-0">Information</p>
        </div>
        <div
            class="tab"
            :class="{ active: currentTab == 'attributes' }"
            @click="switchTab('attributes')"
        >
            <i class="ph-dots-nine"></i>
            <p class="m-0 p-0">Attributes</p>
        </div>
        <div
            class="tab"
            :class="{ active: currentTab == 'images' }"
            @click="switchTab('images')"
        >
            <i class="ph-image"></i>
            <p class="m-0 p-0">Images</p>
        </div>

        <router-link
            :to="`/product/${product_id}/view`"
            class="btn btn-secondary w-100"
        >
            <i class="ph-eye me-1 align-middle"></i>
            Overview
        </router-link>
    </div>
</template>

<style>
.tab {
    display: flex;
    align-items: center;
    padding: 16px;
    gap: 10px;
    border: 1px solid #c2c2c2;
    margin-bottom: 10px;
    border-radius: 4px;
    cursor: pointer;
    font-size: 15px;
    background-color: white;
}

.tab:hover {
    background-color: #4772fa;
    color: white;
}

.active {
    background-color: #4772fa;
    color: white;
}
</style>
