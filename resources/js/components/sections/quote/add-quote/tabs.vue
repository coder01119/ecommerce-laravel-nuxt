<script>
export default {
    props: ["tabs", "currentTab", "switchTab", "overviewLink"],
};
</script>

<template>
    <div
        v-for="tab of tabs"
        class="tab"
        :class="{ active: currentTab == tab.slug }"
        @click="switchTab(tab.slug)"
    >
        <i :class="tab.icon"></i>
        <p class="m-0 p-0">{{ tab.name }}</p>
    </div>

    <div v-if="overviewLink">
        <router-link :to="overviewLink" class="btn btn-secondary w-100">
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
