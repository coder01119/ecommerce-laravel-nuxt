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
                initialView: this.getInitialView(),
                initialEvents: [],
                editable: false,
                selectable: true,
                selectMirror: true,
                dayMaxEvents: true,
                weekends: true,
                eventClick: this.editEventDetails,
            },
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
            statuses: [],
        };
    },
    async mounted() {
        this.getOrders();
        this.getOrderStatuses();
    },
    computed: {
        filteredStatuses() {
            return this.statuses
                .map((status) => {
                    const count = this.orders.filter(
                        (order) => order.status_id === status.id
                    ).length;
                    const percent = (
                        (count / this.orders.length) *
                        100
                    ).toFixed(2);
                    return { ...status, count, percent };
                })
                .filter((status) => {
                    return status.count > 0;
                });
        },
    },
    watch: {
        orders() {
            if (this.orders) {
                var items = [];

                this.orders.map((order) => {
                    const data = {
                        id: order.id,
                        title: `#${order.id}-${order.billing_customer.first_name} ${order.billing_customer.last_name}`,
                        start: new Date(order.date_start),
                        end: new Date(order.date_end),
                        backgroundColor: order.status.color,
                    };
                    items.push(data);
                });

                console.log("items", items);
                this.calendarOptions.events = items;
            }
        },
    },
    methods: {
        async getOrders() {
            console.log("asdf");
            await api
                .get("/orders")
                .then(({ data }) => {
                    this.orders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
        async getOrderStatuses() {
            await api
                .get("/order_statuses")
                .then(({ data }) => {
                    this.statuses = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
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
        formatPrice(price) {
            if (!price) price = 0;
            const formattedPrice = price.toLocaleString("en-US", {
                style: "currency",
                currency: "EUR",
            });
            return formattedPrice;
        },
    },
    components: {
        FullCalendar,
        flatPickr,
    },
};
</script>

<template>
    <b-row>
        <b-col md="9">
            <div class="calendar-wrapper d-lg-flex gap-4">
                <div class="w-100">
                    <b-card no-body class="card-h-100">
                        <div class="">
                            <!-- <div id="calendar"></div> -->
                            <FullCalendar
                                ref="fullCalendar"
                                :options="calendarOptions"
                            />
                        </div>
                    </b-card>
                </div>
            </div>
        </b-col>

        <b-col xl="3">
            <b-card no-body>
                <b-card-header class="d-flex align-items-center">
                    <b-card-title title-tag="h5" class="mb-0 flex-grow-1"
                        >Orders Status
                    </b-card-title>
                    <!-- <div class="dropdown card-header-dropdown">
                        <b-link
                            class="text-reset dropdown-btn"
                            href="#"
                            data-bs-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="ph-dots-three-outline-vertical"></i>
                        </b-link>
                        <div class="dropdown-menu dropdown-menu-end">
                            <b-link class="dropdown-item" href="#">
                                Current Years
                            </b-link>
                            <b-link class="dropdown-item" href="#">
                                Last Years
                            </b-link>
                        </div>
                    </div> -->
                </b-card-header>
                <b-card-body>
                    <!-- <div class="mb-3 pb-1 text-center">
                        <h6 class="mb-0">01 Jan, 2022 - 01 Jan, 2023</h6>
                    </div> -->

                    <b-row
                        class="align-items-center mb-3"
                        v-for="status of filteredStatuses"
                    >
                        <b-col lg="6">
                            <div class="hstack gap-2">
                                <p class="mb-0 flex-grow-1">
                                    {{ status.name }}
                                </p>
                                <h6 class="mb-0">{{ status.count }}</h6>
                            </div>
                        </b-col>
                        <b-col lg="6">
                            <div
                                class="progress animated-progress"
                                role="progressbar"
                                aria-label="Basic example"
                                aria-valuenow="0"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >
                                <div
                                    class="progress-bar progress-bar-striped progress-bar-animated"
                                    :style="{
                                        backgroundColor: status.color,
                                        width: `${status.percent}%`,
                                    }"
                                ></div>
                            </div>
                        </b-col>
                    </b-row>
                </b-card-body>
            </b-card>
        </b-col>
    </b-row>

    <div style="clear: both"></div>

    <b-modal
        v-model="eventModal"
        :title="`#${order?.id} Order`"
        title-class="text-black font-18"
        hide-footer
        body-class="p-4"
        header-class="p-3 bg-info-subtle"
        class="v-modal-custom"
        centered
    >
        <div class="event-details">
            <b-row class="mb-2">
                <b-col md="4">Billing Customer :</b-col>
                <b-col md="8">
                    <h6
                        class="d-block fw-semibold mb-0"
                        id="event-start-date-tag"
                    >
                        {{ order?.billing_customer?.first_name }}
                        {{ order?.billing_customer?.last_name }}
                    </h6>
                </b-col>
            </b-row>
            <b-row class="mb-2">
                <b-col md="4">Shipping Customer :</b-col>
                <b-col md="8">
                    <h6
                        class="d-block fw-semibold mb-0"
                        id="event-start-date-tag"
                    >
                        {{ order?.shipping_customer?.first_name }}
                        {{ order?.shipping_customer?.last_name }}
                    </h6>
                </b-col>
            </b-row>
            <b-row class="mb-2">
                <b-col md="4">Period :</b-col>
                <b-col md="8">
                    <h6
                        class="d-block fw-semibold mb-0"
                        id="event-start-date-tag"
                    >
                        {{ formatDate(order?.date_start) }}
                        -
                        {{ formatDate(order?.date_end) }}
                    </h6>
                </b-col>
            </b-row>
            <b-row class="mb-2">
                <b-col md="4">Status :</b-col>
                <b-col md="8">
                    <h6
                        class="d-block fw-semibold mb-0"
                        id="event-start-date-tag"
                        :style="{ color: order?.status?.color }"
                    >
                        {{ order?.status?.name }}
                    </h6>
                </b-col>
            </b-row>
            <b-row class="mb-2">
                <b-col md="4">Total :</b-col>
                <b-col md="8">
                    <h6
                        class="d-block fw-semibold mb-0"
                        id="event-start-date-tag"
                    >
                        {{ formatPrice(order?.total) }}
                    </h6>
                </b-col>
            </b-row>
        </div>
        <div class="mt-3">
            <ul class="d-flex justify-content-end gap-2 list-unstyled mb-0">
                <li>
                    <router-link
                        :to="`/order/${order?.id}/view`"
                        class="btn btn-subtle-primary btn-icon btn-sm px-4"
                        ><i class="ph-eye"></i>
                        View
                    </router-link>
                </li>
                <li>
                    <router-link
                        :to="`/order/${order?.id}/edit`"
                        class="btn btn-subtle-primary btn-icon btn-sm px-4"
                    >
                        <i class="ri-pencil-fill"></i>
                        Edit
                    </router-link>
                </li>

                <!-- <li>
                    <b-link
                        href="javascript: void(0);"
                        class="btn btn-subtle-danger btn-icon btn-sm remove-item-btn"
                        @click="deleteModalToggle(data)"
                    >
                        <i class="ph-trash"></i>Delete</b-link
                    >
                </li> -->
            </ul>
        </div>
    </b-modal>
</template>
