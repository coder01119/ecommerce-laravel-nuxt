<script>
import moment from "moment";
import "@fullcalendar/core";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import interactionPlugin from "@fullcalendar/interaction";
import bootstrapPlugin from "@fullcalendar/bootstrap";
import listPlugin from "@fullcalendar/list";

import calendar from "../../../../../images/calendar.png";
import api from "../../../../utils/api";

import ShippingLogo from "../../../../../images/shipping-method.png";
import { toast } from "vue3-toastify";

export default {
    data() {
        return {
            calendar,
            calendarOptions: {
                timeZone: "local",
                droppable: true,
                navLinks: true,
                plugins: [
                    dayGridPlugin,
                    timeGridPlugin,
                    interactionPlugin,
                    bootstrapPlugin,
                    listPlugin,
                ],
                firstDay: 1, // Monday (0: Sunday, 1: Monday, 2: Tuesday, etc.)
                themeSystem: "bootstrap",
                headerToolbar: {
                    left: "prev,next today",
                    center: "title",
                    right: "dayGridMonth",
                },
                windowResize: () => {
                    this.getInitialView();
                },
                events: [],
                eventDidMount(info) {
                    info.el.style.backgroundColor = info.backgroundColor;
                    info.el.style.color = "black";
                },
                initialView: this.getInitialView(),
                initialEvents: [],
                editable: false,
                selectable: true,
                selectMirror: true,
                dayMaxEvents: false,
                weekends: true,
                eventClick: this.editEventDetails,
                contentHeight: "auto", // Set the contentHeight to auto to occupy full size
            },
            ShippingLogo,
            submitted: false,

            dataEdit: false,
            showModal: false,
            eventModal: false,
            newEventData: {},
            edit: {},
            deleteId: {},
            event: {},
            config: {
                wrap: true, // set wrap to true only when using 'input-group'
                altFormat: "M j, Y",
                altInput: true,
                dateFormat: "d M, Y",
                mode: "range",
            },
            timeConfig: {
                enableTime: false,
                altInput: true,
                dateFormat: "Z",
                altFormat: "d M, Y",
                mode: "range",
            },
            order: null,
            orders: [],
            order_statuses: [],
            filter: {
                date_start: null,
                date_end: null,
            },
        };
    },
    async mounted() {
        const currentDate = new Date();
        this.filter.date_start = new Date(
            currentDate.getFullYear(),
            currentDate.getMonth() - 2,
            1
        );
        this.filter.date_end = new Date(
            currentDate.getFullYear(),
            currentDate.getMonth() + 2,
            31
        );

        this.$refs.fullCalendar
            .getApi()
            .on("datesSet", this.handleDatesRendered);
        this.getOrderStatuses();
        this.getOrders();
    },
    computed: {
        parentItems() {
            return this.order?.items?.filter((data) => {
                return data.parent_id == null;
            });
        },
        total() {
            var sum = 0;
            for (let i = 0; i < this.parentItems?.length; i++) {
                const item = this.parentItems[i];
                sum += item?.total;
            }
            return sum;
        },
    },
    watch: {
        orders() {
            if (this.orders && this.order_statuses) {
                this.setEvents();
            }
        },
        order_statuses() {
            if (this.orders && this.order_statuses) {
                this.setEvents();
            }
        },
    },
    methods: {
        handleDatesRendered() {
            const calendarApi = this.$refs.fullCalendar.getApi();
            const currentStart = calendarApi.view.currentStart;
            const currentEnd = calendarApi.view.currentEnd;

            this.filter.date_start = new Date(
                currentStart.getFullYear(),
                currentStart.getMonth() - 2,
                1
            );
            this.filter.date_end = new Date(
                currentEnd.getFullYear(),
                currentEnd.getMonth() + 2,
                31
            );

            // Get Order Data
            this.getOrders();
        },
        async getOrders() {
            await api
                .get(
                    `/orders?date_start=${this.filter.date_start}&date_end=${this.filter.date_end}`
                )
                .then(({ data }) => {
                    this.orders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrderStatuses() {
            await api
                .get(`/order_statuses`)
                .then(({ data }) => {
                    this.order_statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        setEvents() {
            var items = [];

            const filteredOrders = this.orders.filter((order) => {
                const status = this.order_statuses.find(
                    (status) => status.id === order.status_id
                );
                return status && status.show_in_calendar == 1;
            });

            filteredOrders.map((order) => {
                const data = {
                    id: order.id,
                    orderNumber: order.order_number,
                    title: `#${order.order_number}-${order.billing_customer.first_name} ${order.billing_customer.last_name}`,
                    start: this.calculateDiffDate(
                        order?.date_start,
                        -order?.shipping_method?.method
                            ?.admin_amount_days_before
                    ),
                    end: this.calculateDiffDate(
                        order?.date_end,
                        order?.shipping_method?.method?.admin_amount_days_after
                    ),
                    backgroundColor: order.status.color + "E0",
                    textColor: "black",
                };

                items.push(data);
            });

            this.calendarOptions.events = items;
        },
        formatDate(date) {
            var monthNames = [
                "January",
                "February",
                "March",
                "April",
                "May",
                "June",
                "July",
                "August",
                "September",
                "October",
                "November",
                "December",
            ];
            var d = new Date(date),
                month = "" + monthNames[d.getMonth()],
                day = "" + d.getDate(),
                year = d.getFullYear();
            if (month.length < 2) month = "0" + month;
            if (day.length < 2) day = "0" + day;
            return [day + " " + month, year].join(",");
        },
        dateStamp(start, end) {
            let date;
            if (end == null) {
                date = this.formatDate(start);
            } else {
                date = this.formatDate(start) + " - " + this.formatDate(end);
            }
            return date;
        },

        /**
         * Delete event
         */
        deleteEvent() {
            this.edit.remove();
            this.eventModal = false;
            this.showModal = false;
        },
        /**
         * Modal open for add event
         */
        dateClicked(info) {
            this.event = {};
            this.newEventData = info;
            this.showModal = true;
            this.dataEdit = false;
        },
        /**
         * Modal open for edit event
         */
        async editEventDetails(info) {
            this.edit = info.event;
            this.event.id = this.edit.id;

            await api
                .get("/orders/" + info.event.id)
                .then(({ data }) => {
                    this.order = data;

                    if (data?.shipping_method?.data) {
                        this.order.shipping_method.data = JSON.parse(
                            data.shipping_method.data
                        );
                    }

                    this.dataEdit = true;
                    this.eventModal = true;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },

        getInitialView() {
            if (window.innerWidth >= 768 && window.innerWidth < 1200) {
                return "timeGridWeek";
            } else if (window.innerWidth <= 768) {
                return "listMonth";
            } else {
                return "dayGridMonth";
            }
        },

        //
        toggleModal() {
            this.showModal = true;
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },

        // cancel button
        cancelbtn() {
            this.showModal = false;
            this.eventModal = true;
        },
        formatDateYMD(date) {
            const newDate = new Date(date);
            // Formatting options
            const options = {
                year: "numeric",
                month: "long",
                day: "numeric",
            };

            const formattedDate = newDate.toLocaleDateString("en-US", options);
            return formattedDate;
            // Do something with the formatted date
        },
        formatPrice(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
        printInvoice() {
            api.get(`/orders/${this.order?.id}/invoice`, {
                responseType: "blob",
            })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data], { type: "application/pdf" })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {
                    // Handle error
                });
        },
        printPackingSlip() {
            api.get(`/orders/${this.order?.id}/packingslip`, {
                responseType: "blob",
            })
                .then((response) => {
                    const url = window.URL.createObjectURL(
                        new Blob([response.data], { type: "application/pdf" })
                    );

                    // Open PDF in a new tab
                    const newTab = window.open();
                    newTab.document.open();
                    newTab.document.write(`
                            <style>
                                body {
                                    margin: 0;
                                }
                            </style>
                            <iframe src="${url}" style="width: 100%; height: 100%;" frameborder="0"></iframe>
                        `);
                    newTab.document.close();
                })
                .catch((error) => {
                    // Handle error
                });
        },

        calculateDiffDate(date, diff) {
            var updatedDate = new Date(date);
            updatedDate.setDate(updatedDate.getDate() + diff);

            if (updatedDate.getDay() === 0) {
                updatedDate.setDate(updatedDate.getDate() + 1);
            }

            if (diff > 0) {
                updatedDate.setDate(updatedDate.getDate() + 1);
            }

            return updatedDate;
        },
        changeOrderStatus(order, status) {
            if (order.status.slug !== status.slug) {
                const data = {
                    status_id: status.id,
                };

                api.put("/orders/" + order.id, data)
                    .then(({ data }) => {
                        toast.success(
                            `Updated order from ${order.status.name} to ${status.name}.`
                        );
                        this.order = data;
                    })
                    .catch(({ response: { data } }) => {})
                    .finally(() => {});
            }
        },
    },
    components: {
        FullCalendar,
        flatPickr,
    },
};
</script>

<template>
    <div class="calendar-wrapper d-lg-flex gap-4">
        <div class="w-100">
            <b-card no-body class="card-h-100">
                <div class="">
                    <FullCalendar
                        ref="fullCalendar"
                        :options="calendarOptions"
                    />
                </div>
            </b-card>
        </div>
    </div>

    <div style="clear: both"></div>

    <b-modal
        v-model="eventModal"
        :title="`Order Detail`"
        title-class="text-black font-18"
        hide-footer
        body-class="p-4"
        header-class="p-3 bg-info-subtle"
        class="v-modal-custom"
        size="xl"
        centered
    >
        <div class="event-details">
            <div
                class="d-flex justify-content-between align-items-center border-bottom pb-3"
            >
                <h3 class="m-0 p-0">#{{ order?.order_number }}</h3>
                <div
                    class="d-flex jusitfy-content-end align-items-center gap-3"
                >
                    <div
                        class="d-flex justify-content-center align-items-center gap-4"
                    >
                        <div class="text-end">
                            <p class="text-muted mb-2">Begindatum</p>
                            <h6 class="fs-md mb-0">
                                {{ formatDateYMD(order?.date_start) }}
                            </h6>
                        </div>

                        <div class="text-end">
                            <p class="text-muted mb-2">Einddatum</p>
                            <h6 class="fs-md mb-0">
                                {{ formatDateYMD(order?.date_end) }}
                            </h6>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <b-button variant="primary" @click="printInvoice">
                            <i class="ph-file-pdf align-middle me-1"></i>
                            Invoice
                        </b-button>
                        <b-button variant="primary" @click="printPackingSlip">
                            <i class="ph-file-pdf align-middle me-1"></i>
                            Packing Slip
                        </b-button>

                        <router-link :to="`/order/${order?.id}/view`">
                            <b-button variant="secondary">
                                <i class="ph-eye align-middle"></i>
                                View
                            </b-button>
                        </router-link>
                    </div>
                </div>
            </div>
            <b-row class="mt-3 border-bottom pb-3">
                <b-col md="3">
                    <div class="flex-grow-1">
                        <b-card-title title-tag="h6" class="mb-3">
                            Billing Customer
                        </b-card-title>
                        <p class="fw-medium fs-md mb-1">
                            <router-link
                                :to="`/customers/view/${order?.billing_customer?.id}`"
                            >
                                {{
                                    order?.billing_customer?.first_name +
                                    " " +
                                    order?.billing_customer?.last_name
                                }}
                            </router-link>
                        </p>
                        <p class="text-muted mb-1">
                            {{ order?.billing_customer?.email }} |
                            {{ order?.billing_customer?.phone }}
                        </p>
                        <p class="text-muted mb-0">
                            {{ order?.billing_customer?.full_address }}
                        </p>
                    </div>
                </b-col>
                <b-col md="3">
                    <div class="flex-grow-1">
                        <b-card-title title-tag="h6" class="mb-3">
                            Shipping Customer
                        </b-card-title>
                        <p class="fw-medium fs-md mb-1">
                            <router-link
                                :to="`/customers/view/${order?.shipping_customer?.id}`"
                            >
                                {{
                                    order?.shipping_customer?.first_name +
                                    " " +
                                    order?.shipping_customer?.last_name
                                }}
                            </router-link>
                        </p>
                        <p class="text-muted mb-1">
                            {{ order?.shipping_customer?.email }} |
                            {{ order?.shipping_customer?.phone }}
                        </p>
                        <p class="text-muted mb-0">
                            {{ order?.shipping_customer?.full_address }}
                        </p>
                    </div>
                </b-col>
                <b-col md="3">
                    <div class="flex-grow-1">
                        <b-card-title title-tag="h6" class="mb-3">
                            Shipping Method
                        </b-card-title>
                        <p class="fw-medium fs-md mb-1">
                            {{
                                order?.shipping_method?.method?.name ||
                                "Shpping method is not selected."
                            }}
                        </p>
                        <div class="d-flex gap-3 mb-1">
                            <p class="text-muted mb-0">
                                Tax:
                                {{
                                    formatPrice(
                                        order?.shipping_method?.tax_total
                                    )
                                }}
                            </p>
                            <p class="text-muted mb-0">
                                Total:
                                {{ formatPrice(order?.shipping_method?.total) }}
                            </p>
                        </div>

                        <p
                            class="text-muted mb-1"
                            v-if="
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point
                            "
                        >
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.address
                            }},
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.house_number
                            }},
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.city
                            }},
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.postal_code
                            }},
                            {{
                                order?.shipping_method?.data
                                    ?.sjoeff_pickup_point?.country
                            }}
                        </p>
                        <p class="text-muted mb-0">
                            Order datum:
                            {{ formatDateYMD(order?.created_at) }}
                        </p>
                    </div>
                </b-col>
                <b-col md="3">
                    <div class="flex-grow-1">
                        <b-card-title title-tag="h6" class="mb-3">
                            Payment Info
                        </b-card-title>
                        <p class="fw-medium fs-md mb-1">
                            ID:
                            {{
                                order?.payment_method?.transaction_id || "None"
                            }}
                        </p>
                        <p class="text-muted mb-1">
                            Payment Method:
                            <b>
                                {{
                                    order?.payment_method?.payment_method
                                        ?.name || "Not selected"
                                }}
                            </b>
                        </p>
                        <p class="text-muted mb-0">
                            Payment Status:

                            <span
                                v-if="order && order?.payment_method?.paid == 0"
                                class="text-danger"
                            >
                                Unpaid
                            </span>
                            <span v-else class="text-success">Paid</span>
                        </p>
                    </div>
                </b-col>
            </b-row>

            <b-row class="p-2 mt-2">
                <b-card-header class="d-flex align-items-center">
                    <b-card-title title-tag="h6" class="mb-2 flex-grow-1">
                        Product Items
                    </b-card-title>
                </b-card-header>
                <b-card-body>
                    <div class="table-responsive">
                        <table
                            class="table align-middle table-nowrap table-borderless"
                        >
                            <thead class="table-active">
                                <tr>
                                    <th>Items</th>
                                    <th class="text-end">Cost</th>
                                    <th class="text-end">Quantity</th>
                                    <th class="text-end">Total</th>
                                    <th class="text-end">BTW</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="item of parentItems"
                                    class="align-items-start"
                                >
                                    <td class="w-100">
                                        <div
                                            class="product-item d-flex align-items-center gap-2"
                                        >
                                            <div
                                                class="avatar-sm flex-shrink-0 rounded"
                                            >
                                                <img
                                                    :src="
                                                        item.product.thumbnail
                                                    "
                                                    alt=""
                                                    class="avatar-sm"
                                                />
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="fs-md">
                                                    <router-link
                                                        :to="`/product/${item.product.id}/view`"
                                                        class="text-reset"
                                                    >
                                                        {{ item.product.name }}
                                                    </router-link>
                                                </h6>
                                                <div
                                                    v-for="subItem of order?.items"
                                                >
                                                    <div
                                                        class="text-muted d-flex gap-2"
                                                        v-if="
                                                            subItem.parent_id ==
                                                            item.id
                                                        "
                                                    >
                                                        <p class="m-0">
                                                            {{
                                                                subItem.product
                                                                    .name
                                                            }}
                                                        </p>
                                                        x
                                                        <p class="m-0">
                                                            {{
                                                                subItem.quantity
                                                            }}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-medium text-end">
                                        {{ formatPrice(item.total) }}
                                    </td>
                                    <td class="fw-medium text-end">
                                        {{ item.quantity }}
                                    </td>
                                    <td class="fw-medium text-end">
                                        {{ formatPrice(item.total) }}
                                    </td>
                                    <td
                                        class="fw-medium text-end"
                                        style="color: rgb(180, 180, 180)"
                                    >
                                        {{ formatPrice(item.tax_total) }}
                                    </td>
                                </tr>
                                <tr class="align-items-start border">
                                    <td class="w-100">
                                        <div
                                            class="product-item d-flex align-items-center gap-2"
                                        >
                                            <div
                                                class="avatar-sm flex-shrink-0 rounded"
                                            >
                                                <img
                                                    :src="ShippingLogo"
                                                    alt=""
                                                    class="avatar-sm"
                                                />
                                            </div>
                                            <div class="">
                                                <h6 class="fs-md m-0">
                                                    {{
                                                        order?.shipping_method
                                                            ?.method?.name
                                                    }}
                                                </h6>
                                                <!-- <div class="d-flex gap-1">
                                                    <p class="m-0">
                                                        Artikelen:
                                                    </p>
                                                    <div>
                                                        <p
                                                            v-for="item of parentItems"
                                                            class="m-0"
                                                        >
                                                            {{
                                                                item.product
                                                                    .name
                                                            }}
                                                            x
                                                            {{ item.quantity }}
                                                        </p>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </td>
                                    <td class="fw-medium text-end"></td>
                                    <td class="fw-medium text-end"></td>
                                    <td class="fw-medium text-end">
                                        {{
                                            formatPrice(
                                                order?.shipping_method?.total
                                            )
                                        }}
                                    </td>
                                    <td
                                        class="fw-medium text-end"
                                        style="color: rgb(180, 180, 180)"
                                    >
                                        {{
                                            formatPrice(
                                                order?.shipping_method
                                                    ?.tax_total
                                            )
                                        }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </b-card-body>
            </b-row>

            <b-row>
                <b-col xxl="9" lg="9">
                    <b-row
                        class="gy-1 justify-content-start"
                        v-if="order?.note"
                    >
                        <b-col sm="4">
                            <div class="text-lef">
                                <p class="text-muted mb-2">Order Note</p>
                                <h6 class="fs-md mb-0">
                                    {{ order?.note }}
                                </h6>
                            </div>
                        </b-col>
                    </b-row>
                </b-col>
                <b-col xxl="3" lg="3">
                    <b-card no-body class="m-0">
                        <b-card-body class="p-0">
                            <div class="table-responsive table-card">
                                <table class="table table-borderless mb-0">
                                    <tbody>
                                        <tr>
                                            <td>Subtotaal:</td>
                                            <td class="text-end">
                                                {{ formatPrice(total) }}
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>BTW:</td>
                                            <td class="text-end">
                                                {{
                                                    formatPrice(
                                                        order?.shipping_method
                                                            ?.total
                                                    )
                                                }}
                                            </td>
                                        </tr>
                                        <tr
                                            class="border-top border-top-dashed"
                                        >
                                            <th scope="row">Totaal:</th>
                                            <th class="text-end">
                                                {{ formatPrice(order?.total) }}
                                            </th>
                                        </tr>
                                        <tr>
                                            <td>Borg:</td>
                                            <td class="text-end">
                                                {{ formatPrice(0) }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </b-card-body>
                    </b-card>
                </b-col>
            </b-row>

            <b-row>
                <b-card-header class="d-flex align-items-center">
                    <b-card-title title-tag="h6" class="mb-2 flex-grow-1">
                        Order Status
                    </b-card-title>
                </b-card-header>
                <b-card-body class="d-flex gap-2 flex-wrap">
                    <div
                        v-for="status in order_statuses"
                        class="py-1 px-2 cursor-pointer"
                        :style="{
                            border: `1px solid ${status.color}A0`,
                            background:
                                status.slug == order?.status?.slug
                                    ? status.color
                                    : 'transparent',
                            color:
                                status.slug == order?.status?.slug
                                    ? 'white'
                                    : 'black',
                        }"
                        v-on:click="changeOrderStatus(order, status)"
                    >
                        {{ status.name }}
                    </div>
                </b-card-body>
            </b-row>
        </div>
    </b-modal>
</template>
