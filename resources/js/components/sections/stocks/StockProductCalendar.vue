<script>
import "@fullcalendar/core";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import interactionPlugin from "@fullcalendar/interaction";
import bootstrapPlugin from "@fullcalendar/bootstrap";
import listPlugin from "@fullcalendar/list";

import api from "../../../utils/api";
import OrderDetailModal from "../../common/OrderDetailModal.vue";

export default {
    props: ["product"],
    data() {
        return {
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
                dayCellClassNames: ["test"],
                dayCellContent: (e) => {
                    let stock = this.stocks[parseInt(e.dayNumberText)];

                    if (!stock) {
                        stock = 0;
                    }

                    return {
                        html: `
                            <div style="display: flex; justify-content: space-between; width: 100%;">
                                <div style="text-align: left;"> ${stock}</div>
                                <div style="text-align: right;">${e.dayNumberText}</div>
                            </div>`,
                    };
                },
                dayCellDidMount: (e) => {
                    // console.log("dayCellDidMount", e);
                    // change the width to 100% of .fc-daygrid-day-number element of el
                    const dayNumberElement = e.el.querySelector(
                        ".fc-daygrid-day-number"
                    );
                    if (dayNumberElement) {
                        dayNumberElement.style.width = "100%";
                        dayNumberElement.style.borderRadius = "0";
                    }
                },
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
            order_statuses: [],
            filter: {
                date_start: null,
                date_end: null,
            },
            isLoading: false,
            stocks: [],
        };
    },
    watch: {
        product() {
            console.log("value", this.product);
            if (this.product) {
                this.getOrders();
                this.getStocks();
            }
        },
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
        stocks() {
            if (this.stocks) {
                // Set Day Cell Conent
                this.$refs.fullCalendar.getApi().render();
            }
        },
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
        this.getStocks();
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
            this.getStocks();
        },
        async getOrders() {
            if (!this.product) {
                return;
            }

            this.isLoading = true;
            await api
                .get(
                    `/orders?date_start=${this.filter.date_start}&date_end=${this.filter.date_end}&product=${this.product?.id}&bundle_products=${this.product?.id}`
                )
                .then(({ data }) => {
                    this.orders = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        async getStocks() {
            if (!this.product) {
                return;
            }

            const calendarApi = this.$refs.fullCalendar.getApi();
            const currentStart = calendarApi.view.currentStart;

            await api
                .post(`/products/${this.product.id}/month_stock`, {
                    month: currentStart.getMonth() + 1,
                    year: currentStart.getFullYear(),
                })
                .then(({ data }) => {
                    this.stocks = data;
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
        },
        /**
         * Modal open for add event
         */
        dateClicked(info) {
            this.event = {};
            this.newEventData = info;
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
            this.dataEdit = false;
            this.event = {};
            this.submitted = false;
        },

        // cancel button
        closeModal() {
            this.eventModal = false;
        },

        calculateDiffDate(date, diff) {
            var updatedDate = new Date(date);
            updatedDate.setDate(updatedDate.getDate() + diff);

            // If Sunday, add 1 day, because Sunday is not a working day
            if (updatedDate.getDay() === 0) {
                updatedDate.setDate(updatedDate.getDate() + 1);
            }

            if (diff > 0) {
                updatedDate.setDate(updatedDate.getDate() + 1);
            }

            return updatedDate;
        },
    },
    components: {
        FullCalendar,
        flatPickr,
        OrderDetailModal,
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

    <OrderDetailModal
        :eventModal="eventModal"
        :closeModal="closeModal"
        :order="order"
    />
    <LoadingIndicator :isLoading="isLoading" />
</template>

<style scoped>
.test .fc-daygrid-day-top {
    width: 100px !important;
    background: black;
}
</style>
