<template>
    <div v-if="isLoading" class="loading-indicator">
        <div>
            <img src="/images/loading.gif" alt="Loading..." height="150" />
            <p class="loading-text">LOADING...</p>
        </div>
    </div>
</template>

<script>
export default {
    props: ["isLoading", "product", "setProduct"],
    created() {},
};
</script>

<style>
.loading-indicator {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background-color: rgba(255, 255, 255, 0.5);
    z-index: 9999;
}
.loading-text {
    font-size: 1.5rem;
    font-weight: 600;
    color: #000;
    margin-top: 1rem;
    text-align: center;
}
</style>
