<script setup>
import axios from "axios";

const props = defineProps({
    isMapOpen: Boolean,
});
const emit = defineEmits(["updateIsMapOpen"]);
const cart = useCartStore();
const shippingAddress = computed(() => cart.shippingAddress);

const isOpen = ref(props.isMapOpen);
const focusedPoint = ref(null);
const pickupPoints = ref([]);
const searchQuery = ref(shippingAddress.value?.zipcode || "");
const isLoading = ref(false);

watch(shippingAddress, () => {
    searchQuery.value = shippingAddress.value?.zipcode || "";
});

const fetchPickupPoints = async () => {
    isLoading.value = true;

    // trim the postal code
    const postalcode = searchQuery.value.replace(/\s/g, "");

    const { data: pickupPointsData } = await axios.get(
        `/api/pickup_points?distributor=postnl&country=NL&postalcode=${postalcode}`
    );
    isLoading.value = false;
    pickupPoints.value = pickupPointsData.value;

    if (pickupPointsData.value.length > 0) {
        focusedPoint.value = pickupPointsData.value[0];
    }
};

watch(
    () => props.isMapOpen,
    (value) => {
        isOpen.value = value;

        if (value) {
            fetchPickupPoints();
        }
    }
);

watch(isOpen, () => {
    emit("updateIsMapOpen", isOpen.value);
});

watch(focusedPoint, () => {
    if (focusedPoint.value) {
        const element = document.getElementById(
            "list-" + focusedPoint.value.identifier
        );
        if (!element) return;

        if (
            element.getBoundingClientRect().top < 0 ||
            element.getBoundingClientRect().top > window.innerHeight
        ) {
            element.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    }
});

onMounted(async () => {
    fetchPickupPoints();
});

const updateFocusedPoint = (point) => {
    focusedPoint.value = point;
};

const selectPoint = (point) => {
    cart.setPickupPoint(point);
    isOpen.value = false;
};
</script>

<template>
    <!-- delete modal -->
    <b-modal body-class="p-md-5" modal-class="zoomIn" hide-footer centered>
        <div class="text-center">
            <div class="text-danger">
                <i class="bi bi-trash display-4"></i>
            </div>
            <div class="mt-4">
                <h3 class="mb-2">Are you sure ?</h3>
                <p class="text-muted fs-lg mx-3 mb-0">
                    Are you sure you want to remove this record ?
                </p>
            </div>
        </div>
        <div class="d-flex gap-2 justify-content-center mt-4 mb-2">
            <b-button
                type="button"
                variant="light"
                class="w-sm btn-hover"
                @click="setDeleteModal(false)"
                >Close</b-button
            >
            <b-button
                type="button"
                variant="danger"
                class="w-sm btn-hover"
                id="delete-record"
                @click="deleteData"
            >
                Yes,Delete It!
            </b-button>
        </div>
    </b-modal>
</template>
