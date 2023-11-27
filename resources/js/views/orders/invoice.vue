<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import signature from "../../../images/invoice-signature.svg";
import logoDark from "../../../images/logo-dark.png";
import api from "../../utils/api";

import postnl from "../../../images/brands/postnl-3.svg";

export default {
    data() {
        return {
            title: "Order Invoice",
            items: [
                {
                    text: "Order",
                    href: "/orders",
                },
                {
                    text: "Order Invoice",
                    active: true,
                },
            ],
            signature,
            logoDark,
            postnl,
            order_id: null,
            order: {},
        };
    },
    async mounted() {
        this.order_id = this.$route.params.order_id;
    },
    watch: {
        order_id() {
            if (this.order_id) {
                this.getOrder(this.order_id);
            }
        },
    },
    computed: {
        tax_total() {
            var sum = 0;
            for (let i = 0; i < this.parentItems?.length; i++) {
                const item = this.parentItems[i];
                sum += item?.tax_total;
            }
            return sum;
        },
        total() {
            var sum = 0;
            for (let i = 0; i < this.parentItems?.length; i++) {
                const item = this.parentItems[i];
                sum += item?.total;
            }
            return sum;
        },
        parentItems() {
            return this.order?.items?.filter((data) => {
                return data.parent_id == null;
            });
        },
    },
    methods: {
        async getOrder(order_id) {
            await api
                .get("/orders/" + order_id)
                .then(({ data }) => {
                    this.order = data;

                    if (data?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            data.shipping_method.data
                        );
                        console.log(
                            "----------------",
                            this.order.shipping_method.data
                        );
                    }
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        formatDateYMD(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                day: "numeric",
                month: "long",
                year: "numeric",
            };

            const formattedDate = newDate
                .toLocaleDateString("nl-NL", options)
                .replace(",", "");
            return formattedDate;
        },
        calculateDiffDate(date, diff) {
            var updatedDate = new Date(date);
            updatedDate.setDate(updatedDate.getDate() + diff);

            if (updatedDate.getDay() === 0) {
                updatedDate.setDate(updatedDate.getDate() + 1);
            }

            return this.formatDateYMD(updatedDate);
        },
        formatPrice(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
        print() {
            var elementToPrint = document.getElementById("invoice");
            var printWindow = window.open("", "_blank");
            printWindow.document.write(
                "<html><head><title>Print</title>" +
                    "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css'>" +
                    "</head><body>"
            );
            printWindow.document.write(elementToPrint.innerHTML);
            printWindow.document.write("</body></html>");
            printWindow.document.close();
            printWindow.print();
        },
    },
    components: {
        Layout,
        PageHeader,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row class="justify-content-center">
            <b-col xxl="6">
                <div class="hstack gap-2 justify-content-end d-print-none mb-4">
                    <router-link :to="`/order/${order.id}/edit`">
                        <b-button variant="secondary">
                            <i class="ri-pencil-fill align-middle me-1"></i>
                            Edit
                        </b-button>
                    </router-link>
                    <router-link :to="`/order/${order.id}/view`">
                        <b-button variant="primary">
                            <i class="ph-eye align-middle me-1"></i>
                            View
                        </b-button>
                    </router-link>
                    <button class="btn btn-success" v-on:click="print">
                        <i class="ri-printer-line align-bottom me-1"></i>
                        Print
                    </button>
                </div>
                <b-card no-body class="overflow-hidden" id="invoice">
                    <b-card-body
                        class="z-1 position-relative px-5"
                        style="
                            font-size: 12.5px;
                            font-weight: 400;
                            max-width: 794px;
                            margin: auto;
                        "
                    >
                        <div class="d-flex align-items-start gap-5">
                            <img
                                :src="logoDark"
                                class="card-logo"
                                alt="logo light"
                                style="width: 50%"
                            />
                            <div>
                                <p class="m-0"><b>HuurbijDaniek.nl</b></p>
                                <p class="m-0">A de Graaflaan 5</p>
                                <p class="m-0">2481KL Woubrugge</p>
                                <p class="m-0">Telefoonnummer: 085-0600 996</p>
                                <p class="m-0">
                                    E-mail: Klantenservice@huurbijdaniek.nl
                                </p>
                            </div>
                        </div>
                        <div class="mt-5 d-flex gap-5">
                            <div style="width: 50%">
                                <p class="m-0">
                                    {{ order?.billing_customer?.first_name }}
                                    {{ order?.billing_customer?.last_name }}
                                </p>
                                <p class="m-0">
                                    {{ order?.billing_customer?.address_1 }}
                                    {{ order?.billing_customer?.address_2 }}
                                </p>
                                <p class="m-0">
                                    {{ order?.billing_customer?.zipcode }}
                                    {{ order?.billing_customer?.city }}
                                </p>
                                <p class="m-0">
                                    Telefoonnummer:
                                    {{ order?.billing_customer?.phone }}
                                </p>
                                <p class="m-0">
                                    E-mailadres:
                                    {{ order?.billing_customer?.email }}
                                </p>
                            </div>
                            <div>
                                <p class="m-0">
                                    <label style="width: 100px">Kvk:</label>
                                    76785092
                                </p>
                                <p class="m-0">
                                    <label style="width: 100px">Btw:</label>
                                    Nl003113540B58
                                </p>
                                <p class="m-0">
                                    <label style="width: 100px">IBAN:</label>
                                    NL29 KNAB 0259 8673 30
                                </p>

                                <br />

                                <p class="m-0">
                                    <label style="width: 100px">
                                        Ordernummer:
                                    </label>
                                    {{ order?.order_number }}
                                </p>
                                <p class="m-0">
                                    <label style="width: 100px">
                                        Factuurdatum:
                                    </label>
                                    {{ formatDateYMD(order?.created_at) }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-5">
                            <h4>FACTUUR #{{ order?.invoice_number }}</h4>

                            <table
                                class="table table-borderless table-nowrap align-start mb-0"
                                style="font-size: 12.5px"
                            >
                                <thead>
                                    <tr class="border-bottom border-dark">
                                        <th></th>
                                        <th>Omschrijving</th>
                                        <th class="text-end">Bedrag</th>
                                        <th class="text-end">Totaal</th>
                                        <th class="text-end">Btw</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(item, index) of parentItems"
                                        class="border-bottom"
                                    >
                                        <td>{{ index + 1 }}</td>
                                        <td>
                                            <p class="m-0">
                                                {{ item.product.name }}
                                            </p>

                                            <div
                                                v-for="subItem of order?.items"
                                            >
                                                <p
                                                    v-if="
                                                        subItem.parent_id ==
                                                        item.id
                                                    "
                                                    class="d-flex align-items-center my-1"
                                                >
                                                    {{ subItem.product.name }}:
                                                    {{ subItem.quantity }}
                                                </p>
                                            </div>
                                        </td>
                                        <td class="text-end">
                                            {{ formatPrice(item.total) }}
                                        </td>
                                        <td class="text-end">
                                            {{ formatPrice(item.total) }}
                                        </td>
                                        <td class="text-end">
                                            {{
                                                Math.floor(
                                                    (item.tax_total /
                                                        item.total) *
                                                        100
                                                )
                                            }}%
                                        </td>
                                    </tr>
                                    <tr
                                        class="align-items-start border"
                                        v-if="order?.shipping_method"
                                    >
                                        <td>1</td>
                                        <td class="">
                                            {{
                                                order?.shipping_method?.method
                                                    ?.name
                                            }}
                                        </td>
                                        <td class="text-end">
                                            {{
                                                formatPrice(
                                                    order?.shipping_method
                                                        ?.total
                                                )
                                            }}
                                        </td>
                                        <td class="text-end">
                                            {{
                                                formatPrice(
                                                    order?.shipping_method
                                                        ?.total
                                                )
                                            }}
                                        </td>
                                        <td class="text-end">
                                            {{
                                                Math.floor(
                                                    (order?.shipping_method
                                                        ?.tax_total /
                                                        order?.shipping_method
                                                            ?.total) *
                                                        100
                                                )
                                            }}%
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <table
                            class="table table-borderless table-nowrap align-middle mb-5 ms-auto mt-4"
                            style="width: 200px; font-size: 12.5px"
                        >
                            <tbody>
                                <tr class="border-top border-bottom">
                                    <td class="p-2"><b>Subtotaal:</b></td>
                                    <td class="text-end p-2">
                                        {{ formatPrice(total) }}
                                    </td>
                                </tr>
                                <tr class="border-dark border-bottom">
                                    <td class="p-2"><b>BTW:</b></td>
                                    <td class="text-end p-2">
                                        {{
                                            formatPrice(
                                                order?.shipping_method?.total
                                            )
                                        }}
                                    </td>
                                </tr>
                                <tr class="border-top border-bottom">
                                    <td class="p-2"><b>Totaal:</b></td>
                                    <td class="text-end p-2">
                                        <b> {{ formatPrice(order?.total) }}</b>
                                    </td>
                                </tr>
                                <tr class="border-top border-bottom">
                                    <td class="p-2"><b>Borg:</b></td>
                                    <td class="text-end p-2">
                                        {{ formatPrice(0) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div style="page-break-after: always"></div>
                        <div class="d-flex">
                            <div class="w-100">
                                <p
                                    style="
                                        color: #0093dd;
                                        font-size: 18px;
                                        font-weight: 700;
                                    "
                                >
                                    Verwachte planning:
                                </p>

                                <div
                                    class="mt-3 px-3 py-1"
                                    style="border-left: 4px solid #0093dd"
                                >
                                    <p class="m-0" style="color: #bfbfbf">
                                        Uiterlijke levering bij het Post NL punt
                                        (vaak eerder)
                                    </p>
                                    <p class="m-0">
                                        {{
                                            calculateDiffDate(
                                                order?.date_start,
                                                -order?.shipping_method?.method
                                                    ?.amount_days_before
                                            )
                                        }}
                                    </p>
                                </div>
                                <div
                                    class="mt-3 px-3 py-1"
                                    style="border-left: 4px solid #00b900"
                                >
                                    <p class="m-0" style="color: #bfbfbf">
                                        Jouw huurdatum
                                    </p>
                                    <p class="m-0">
                                        {{ formatDateYMD(order?.date_start) }}
                                    </p>
                                </div>
                                <div
                                    class="mt-3 px-3 py-1"
                                    style="border-left: 4px solid #0093dd"
                                >
                                    <p class="m-0" style="color: #bfbfbf">
                                        Retour sturen via Post NL punt
                                    </p>
                                    <p class="m-0">
                                        {{
                                            calculateDiffDate(
                                                order?.date_end,
                                                order?.shipping_method?.method
                                                    ?.amount_days_after
                                            )
                                        }}
                                    </p>
                                </div>
                            </div>
                            <div class="w-100">
                                <p
                                    class="m-0"
                                    style="
                                        color: #0093dd;
                                        font-size: 18px;
                                        font-weight: 700;
                                    "
                                >
                                    Verwachte bezorgadres:
                                </p>

                                <div
                                    class="mt-3 w-100 d-flex justify-content-between align-items-center"
                                >
                                    <div
                                        class="px-3 py-1"
                                        style="border-left: 4px solid #f9af00"
                                    >
                                        <p class="m-0">
                                            <b>
                                                {{
                                                    order?.shipping_method?.data
                                                        ?.sjoeff_pickup_point
                                                        ?.name
                                                }}
                                            </b>
                                        </p>
                                        <p class="m-0">
                                            {{
                                                order?.shipping_method?.data
                                                    ?.sjoeff_pickup_point
                                                    ?.address
                                            }}
                                            {{
                                                order?.shipping_method?.data
                                                    ?.sjoeff_pickup_point
                                                    ?.house_number
                                            }}
                                        </p>
                                        <p class="m-0">
                                            {{
                                                order?.shipping_method?.data
                                                    ?.sjoeff_pickup_point
                                                    ?.postal_code
                                            }}
                                            {{
                                                order?.shipping_method?.data
                                                    ?.sjoeff_pickup_point?.city
                                            }}
                                        </p>
                                    </div>
                                    <img :src="postnl" alt="" height="65" />
                                </div>
                                <div class="mt-3">
                                    <p class="m-0">
                                        Track & trace wordt verstuurd naar:
                                    </p>
                                    <p class="m-0">
                                        {{ order?.shipping_customer?.email }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 mb-5">
                            <p
                                class="py-2 px-3"
                                style="
                                    border: 3px solid #ffc000;
                                    border-radius: 30px;
                                "
                            >
                                Let op!: Er kan worden afgeweken van deze
                                planning. Indien nodig communiceren wij dit met
                                de klant.
                            </p>
                        </div>

                        <p
                            style="
                                color: #0093dd;
                                font-size: 18px;
                                font-weight: 700;
                            "
                        >
                            Opmerkingen:
                        </p>
                        <p>{{ order?.note }}</p>
                    </b-card-body>
                </b-card>
                <!--end card-->
            </b-col>
            <!--end col-->
        </b-row>
    </Layout>
</template>
