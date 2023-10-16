<script>
export default {
    props: ["currentTab", "switchTab"],
    data() {
        return {};
    },
    async mounted() {},
    setup() {},
    computed: {},
    watch: {},
    methods: {},
    components: {},
};
</script>

<template>
    <div
        class="tab"
        :class="{ active: currentTab == 'Order' }"
        @click="switchTab('Order')"
    >
        <i class="ph-house"></i>
        <p class="m-0 p-0">Order</p>
    </div>
    <div
        class="tab"
        :class="{ active: currentTab == 'Items' }"
        @click="switchTab('Items')"
    >
        <i class="ph-dots-nine"></i>
        <p class="m-0 p-0">Items</p>
    </div>
    <div
        class="tab"
        :class="{ active: currentTab == 'Shipping Method' }"
        @click="switchTab('Shipping Method')"
    >
        <i class="ph-truck"></i>
        <p class="m-0 p-0">Shipping Method</p>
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
