<script>
import "leaflet/dist/leaflet.css";
import { LMap, LMarker, LPopup, LTileLayer } from "@vue-leaflet/vue-leaflet";

export default {
    components: { LMap, LMarker, LPopup, LTileLayer },
    props: {
        pickupPoints: {
            type: Array,
        },
        focusedPoint: {
            type: Object,
        },
    },
    emits: ["update-focused-point"],
    data() {
        return {
            zoom: 18,
        };
    },
    computed: {
        center() {
            return this.focusedPoint
                ? [
                      this.focusedPoint.coordinates.lat,
                      this.focusedPoint.coordinates.lng,
                  ]
                : null;
        },
    },
    methods: {
        updateFocusedPoint(point) {
            this.$emit("update-focused-point", point);
        },
    },
};
</script>

<template>
    <div class="w-100 h-100 overflow-hidden">
        <l-map
            ref="map"
            :zoom="zoom"
            :center="center"
            v-if="center"
            :use-global-leaflet="false"
        >
            <l-tile-layer
                url="https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png"
                attribution='&amp;copy; <a href="https://www.openstreetmap.org/">OpenStreetMap</a> contributors'
                layer-type="base"
                name="OpenStreetMap"
            ></l-tile-layer>
            <template v-for="point in pickupPoints" :key="point.identifier">
                <l-marker
                    :lat-lng="[point.coordinates.lat, point.coordinates.lng]"
                    @click="updateFocusedPoint(point)"
                >
                    <l-popup>
                        <p class="fs-lg fw-bold mb-1 mt-0">{{ point?.name }}</p>
                        <span class="test-base font-[400]">
                            {{ point?.address?.street }}
                            {{ point?.address?.houseNumber }}
                        </span>
                        <br />
                        <span class="test-base font-[400] p-0 m-0">
                            {{ point?.address?.postcode }}
                        </span>
                        <br />
                    </l-popup>
                </l-marker>
            </template>
        </l-map>
    </div>
</template>

<style>
body {
    margin: 0;
}
</style>
