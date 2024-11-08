<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
    emits: ["update-customer"],
    methods: {
        blur(e) {
            let el = e.target;
            let name = el.dataset.name;

            if (
                el.innerText != "" &&
                this.order?.billing_customer[name] != el.innerText
            ) {
                this.$emit("update-customer", this.order?.billing_customer.id, {
                    [name]: el.innerText,
                });
            } else {
                el.innerText = this.order?.billing_customer[name];
            }
        },
        keydown(e) {
            if (e.key.indexOf("Enter") != -1) {
                e.preventDefault();
            }
        },
    },
};
</script>

<template>
    <b-card no-body class="">
        <b-card-body class="d-flex gap-3">
            <div class="flex-grow-1">
                <b-card-title title-tag="h6" class="mb-3">
                    Billing Customer
                </b-card-title>
                <p class="fw-medium fs-md mb-1">
                    <span
                        data-name="first_name"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.shipping_customer?.first_name }}</span
                    >
                    <span
                        data-name="last_name"
                        contenteditable="true"
                        class="d-inline-block px-1"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.shipping_customer?.last_name }}</span
                    >
                    <span
                        class="d-inline-block px-1"
                        v-if="order?.shipping_customer?.company"
                    >
                        (<span
                            data-name="company"
                            contenteditable="true"
                            @blur="blur"
                            @keydown="keydown"
                            >{{ order?.shipping_customer?.company }}</span
                        >)
                    </span>
                </p>
                <div class="mb-0 fs-md">
                    <span
                        data-name="address_1"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.billing_customer?.address_1 }}</span
                    >
                    <span
                        data-name="address_2"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        class="d-inline-block px-2"
                        >{{ order?.billing_customer?.address_2 }}</span
                    >
                </div>
                <p class="mb-0 fs-md">
                    <span
                        data-name="zipcode"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.billing_customer?.zipcode }}</span
                    >
                    <span
                        data-name="city"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        class="d-inline-block px-2"
                        >{{ order?.billing_customer?.city }}</span
                    >
                </p>
                <p class="mb-1 fs-md">
                    <span
                        data-name="email"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.billing_customer?.email }}</span
                    >
                    |
                    <span
                        data-name="phone"
                        contenteditable="true"
                        @blur="blur"
                        @keydown="keydown"
                        >{{ order?.billing_customer?.phone }}</span
                    >
                </p>
            </div>
        </b-card-body>
    </b-card>
</template>
