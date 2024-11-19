<script>
import api from "../../../utils/api";
import pickupPointMap from "./pickup-point-map.vue";

export default {
    components: { pickupPointMap },
    props: {
        isMapOpen: {
            type: Boolean,
        },
        zipcode: {
            type: String,
        },
    },
    emits: ["update-pickup-point"],
    data() {
        return {
            pickupPoints: [],
            focusedPoint: null,
            isLoading: false,
            searchQuery: "",
            isOpen: false,
        };
    },
    watch: {
        zipcode(newValue, oldValue) {
            console.log(newValue);
            this.searchQuery = newValue;
        },

        async searchQuery() {
            await this.fetchPickupPoints();
        },

        isMapOpen() {
            this.isOpen = this.isMapOpen;
        },
    },
    methods: {
        async fetchPickupPoints() {
            if (this.searchQuery) {
                this.isLoading = true;
                // trim the postal code
                const postalcode = this.searchQuery.replace(/\s/g, "");

                await api
                    .get(
                        `/shipping_methods/post-nl/pickup-points?distributor=postnl&country=NL&postalcode=${postalcode}`
                    )
                    .then((points) => {
                        this.pickupPoints = points.data;
                        if (this.pickupPoints.length > 0) {
                            this.focusedPoint = points.data[0];
                        }
                    })
                    .finally(() => {
                        this.isLoading = false;
                    });
            }
        },

        updateFocusedPoint(point) {
            this.focusedPoint = point;
        },

        selectPoint(point) {
            let p = {
                identifier: point.identifier,
                distributor_code: point.distributor.code,
                name: point.name,
                address: point.address.street,
                house_number: point.address.number,
                postal_code: point.address.postcode,
                city: point.address.city,
                country: point.address.country,
            };

            this.$emit("update-pickup-point", p);
        },
    },
};
</script>

<template>
    <b-modal
        body-class="p-3"
        modal-class="zoomIn"
        header-class="p-3"
        hide-footer
        no-close-on-backdrop
        centered
        v-model="isOpen"
        size="lg"
        title="Kies een afhaalpunt"
        id="pickup-points-map"
    >
        <div
            class="d-flex flex-column flex-sm-row justify-content-between position-relative gap-3 w-100"
            style="height: 80vh"
        >
            <div class="w-100 h-100" style="max-width: 400px">
                <div>
                    <p>Vul uw gewenste postcode hier in:</p>
                    <div class="mt-1 d-flex justify-between gap-3">
                        <input
                            type="text"
                            class="form-control"
                            v-model="searchQuery"
                            placeholder="Zoeken..."
                        />
                        <button
                            class="btn btn-success text-white px-3"
                            @click="fetchPickupPoints"
                        >
                            Zoeken
                        </button>
                    </div>
                    <div
                        class="w-100 mt-3 d-sm-none"
                        style="height: 200px; background-color: #f87171"
                    >
                        <pickupPointMap
                            :pickupPoints="pickupPoints"
                            :focusedPoint="focusedPoint"
                            @update-focused-point="updateFocusedPoint"
                        />
                    </div>
                </div>

                <div
                    class="d-flex flex-column gap-2 gap-sm-4 mt-4 overflow-auto"
                    style="height: calc(100% - 98px)"
                >
                    <div v-if="isLoading" class="d-flex flex-column gap-4">
                        <div
                            v-for="index in 6"
                            :key="index"
                            class="border border-custom1 rounded p-2 cursor-pointer"
                        >
                            <div class="bg-primary h-25 w-100 mb-3"></div>
                            <div class="bg-primary h-25 w-75 mb-3"></div>
                            <div class="bg-primary h-25 w-50"></div>
                        </div>
                    </div>

                    <div
                        v-else
                        v-for="point in pickupPoints"
                        :key="point"
                        class="border border-custom1 rounded p-2 cursor-pointer fs-md"
                        @click="focusedPoint = point"
                        :class="{
                            'bg-primary text-white': focusedPoint === point,
                        }"
                        :id="'list-' + point.identifier"
                    >
                        <p class="fs-2xl fw-semibold mb-3">{{ point?.name }}</p>
                        <p class="fw-normal mb-1">
                            {{ point?.address?.street }}
                            {{ point?.address?.number }}
                        </p>
                        <p class="fw-normal mb-0">
                            {{ point?.address?.postcode }}
                        </p>

                        <div class="mt-3" v-if="focusedPoint === point">
                            <div class="fw-normal" style="width: 13rem">
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Maandag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .monday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Dinsdag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .tuesday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Woensdag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .wednesday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Donderdag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .thursday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Vrijdag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .friday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                >
                                    <p class="mb-1">Zaterdag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .saturday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="d-flex justify-content-between align-items-center gap-3 mb-1"
                                    v-if="
                                        point?.openingHours.sunday
                                            ?.businessHours
                                    "
                                >
                                    <p class="mb-1">Zondag</p>
                                    <div>
                                        <p
                                            v-for="day in point?.openingHours
                                                .sunday?.businessHours"
                                            :key="day"
                                            class="mb-1"
                                        >
                                            {{ day.from }} - {{ day.to }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <button
                                class="btn btn-success text-white w-100 mt-3 fw-normal"
                                @click="selectPoint(point)"
                            >
                                Selecteer
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="w-100 d-none d-sm-block">
                <pickupPointMap
                    :pickupPoints="pickupPoints"
                    :focusedPoint="focusedPoint"
                    @update-focused-point="updateFocusedPoint"
                />
            </div>
        </div>
    </b-modal>
</template>

<style>
#pickup-points-map .modal-dialog {
    max-width: 1560px;
}
</style>
