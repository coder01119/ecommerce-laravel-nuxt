<script>
export default {
    props: ["modalShow", "setModalShow", "bundles", "setSelectedBundle"],
    data() {
        return {
            isModalShow: false,
            search: "",
            filteredBundles: [],
            isSearching: false,
        };
    },
    watch: {
        modalShow() {
            this.isModalShow = this.modalShow;
        },
        isModalShow() {
            this.setModalShow(this.isModalShow);
        },
        bundles() {
            this.filteredBundles = this.bundles;
        },
    },
    methods: {
        select(bundle) {
            this.setSelectedBundle(bundle);
            this.setModalShow(false);
        },
        filterBundles() {
            this.isSearching = true;

            this.filteredBundles = this.bundles.filter((bundle) => {
                if (!this.search) {
                    return true;
                }
                return (
                    bundle.name
                        .toLowerCase()
                        .includes(this.search.toLowerCase()) ||
                    bundle.id.toString().includes(this.search)
                );
            });

            this.isSearching = false;
        },
    },
};
</script>

<template>
    <b-modal v-model="isModalShow" hide-footer title="Select a bundle">
        <div class="d-flex gap-2">
            <b-form-input
                v-model="search"
                placeholder="Search bundle"
                class="mb-2"
                v-on:keyup.enter="filterBundles"
            />
            <b-button variant="primary" class="mb-2" @click="filterBundles">
                <i v-if="isSearching" class="ph ph-spinner-gap"></i>
                <i v-else class="ph ph-magnifying-glass"></i>
            </b-button>
        </div>

        <div class="bundlesList">
            <div
                v-for="bundle of filteredBundles"
                :key="bundle.id"
                class="bundle-item d-flex gap-4 align-items-center"
                @click="select(bundle)"
            >
                {{ bundle?.id }}
                <div style="width: 50px">
                    <img :src="bundle.thumbnail" alt="" style="width: 50px" />
                </div>
                <div>
                    <div>{{ bundle.full_name || bundle.name }}</div>
                    <div>{{ formatPriceToEUR(bundle.price) }}</div>
                </div>
            </div>
        </div>
    </b-modal>
</template>

<style scoped>
.bundlesList {
    cursor: pointer;
    max-height: 400px;
    overflow-y: auto;
}

.bundle-item {
    padding: 10px;
    border-bottom: 1px solid #e9ecef;
}

.bundle-item:hover {
    background-color: #e2f0fe;
}
</style>
