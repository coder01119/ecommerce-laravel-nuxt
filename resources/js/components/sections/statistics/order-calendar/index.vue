<script>
import moment from "moment";
import "@fullcalendar/core";
import flatPickr from "vue-flatpickr-component";
import "flatpickr/dist/flatpickr.css";
import FullCalendar from "@fullcalendar/vue3";
import dayGridPlugin from "@fullcalendar/daygrid";
import timeGridPlugin from "@fullcalendar/timegrid";
import interactionPlugin, { Draggable } from "@fullcalendar/interaction";
import bootstrapPlugin from "@fullcalendar/bootstrap";
import listPlugin from "@fullcalendar/list";
import { INITIAL_EVENTS, categories } from "./utils";

// avatar imgs
import avatar1 from "../../../../../images/users/32/avatar-1.jpg";
import avatar2 from "../../../../../images/users/32/avatar-2.jpg";
import avatar3 from "../../../../../images/users/32/avatar-3.jpg";
import avatar5 from "../../../../../images/users/32/avatar-5.jpg";

import calendar from "../../../../../images/calendar.png";
import api from "../../../../utils/api";

export default {
    data() {
        return {
            avatar1,
            avatar2,
            avatar3,
            avatar5,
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
                    right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth",
                },
                windowResize: () => {
                    this.getInitialView();
                },
                events: [],
                initialView: this.getInitialView(),
                initialEvents: [],
                editable: true,
                selectable: true,
                selectMirror: true,
                dayMaxEvents: true,
                weekends: true,
                dateClick: this.dateClicked,
                eventClick: this.editEventDetails,
            },
            submitted: false,

            currentEvents: [],
            dataEdit: false,
            showModal: false,
            eventModal: false,
            categories: categories,
            newEventData: {},
            edit: {},
            deleteId: {},
            event: {
                title: "",
                date: "",
                location: "",
                description: "",
                type: "",
                calendardates: "",
            },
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
            orders: [],
            statuses: [],
        };
    },
    // mounted() {
    //     // new Draggable(document.getElementById("external-events"), {
    //     //     itemSelector: ".external-event",
    //     //     eventData: function (eventEl) {
    //     //         return {
    //     //             title: eventEl.innerText,
    //     //             start: new Date(),
    //     //             className: eventEl.getAttribute("data-class"),
    //     //         };
    //     //     },
    //     // });
    // },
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
                        // className: "bg-primary-subtle",
                        location: "San Francisco, US",
                        allDay: false,
                        extendedProps: {
                            department: "All Day Event",
                        },
                        description:
                            "An all-day event is an event that lasts an entire day or longer",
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
        editEventDetails(info) {
            this.edit = info.event;
            this.event.title = this.edit.title;
            this.event.type = this.edit.classNames;
            this.event.date = this.dateStamp(this.edit.start, this.edit.end);
            this.event.location = this.edit.extendedProps.location;
            this.event.description = this.edit.extendedProps.description;
            this.event.calendardates =
                moment(this.edit.start).toISOString() +
                " to " +
                moment(
                    this.edit.end ? this.edit.end : this.edit.start
                ).toISOString();
            this.dataEdit = true;
            this.eventModal = true;
        },
        handleSubmit() {
            if (this.dataEdit) {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.title &&
                    this.event.calendardates &&
                    this.event.location &&
                    this.event.description &&
                    this.event.type
                ) {
                    const editTitle = this.event.title;
                    const edittype = this.event.type;
                    const editLocation = this.event.location;
                    const editDescription = this.event.description;
                    const date = this.event.calendardates
                        .split(" ")
                        .filter((item) => item !== "to");
                    const startDate = date[0];
                    const endDate = date[1];

                    this.edit.setProp("title", editTitle);
                    this.edit.setProp("classNames", edittype);
                    this.edit.setStart(startDate);
                    this.edit.setEnd(endDate);
                    this.edit.setExtendedProp("location", editLocation);
                    this.edit.setExtendedProp("description", editDescription);
                    this.showModal = false;
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.title &&
                    this.event.calendardates &&
                    this.event.location &&
                    this.event.description &&
                    this.event.type
                ) {
                    const title = this.event.title;
                    const type = this.event.type;
                    const location = this.event.location;
                    const description = this.event.description;
                    const date = this.event.calendardates
                        .split(" ")
                        .filter((item) => item !== "to");
                    const startDate = date[0];
                    const endDate = date[1];
                    const calendarApi = this.$refs.fullCalendar.getApi();

                    calendarApi.addEvent({
                        id: Math.floor(Math.random() * 100 + 20) - 20,
                        title,
                        start: startDate,
                        end: endDate,
                        classNames: type,
                        extendedProps: {
                            department: "All Day Event",
                            location: location,
                            description: description,
                        },
                    });

                    this.showModal = false;
                    this.event = {};
                    this.newEventData = {};
                }
            }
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

        // edit button
        editbtn() {
            (this.showModal = true), (this.eventModal = false);
        },

        // cancel button
        cancelbtn() {
            this.showModal = false;
            this.eventModal = true;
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
                    <div class="dropdown card-header-dropdown">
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
                    </div>
                </b-card-header>
                <b-card-body>
                    <div class="mb-3 pb-1 text-center">
                        <h6 class="mb-0">01 Jan, 2022 - 01 Jan, 2023</h6>
                    </div>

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
        v-model="showModal"
        :title="this.dataEdit ? this.event.title : 'Add Event'"
        title-class="text-black font-18"
        body-class="p-4"
        header-class="p-3 bg-info-subtle"
        hide-footer
        class="v-modal-custom"
        centered=""
    >
        <form @submit.prevent="handleSubmit">
            <div class="text-end" v-if="this.dataEdit">
                <b-link
                    href="#"
                    class="btn btn-sm btn-subtle-primary"
                    id="edit-event-btn"
                    @click="cancelbtn"
                >
                    Cancel</b-link
                >
            </div>
            <b-row>
                <b-col cols="12">
                    <div class="mb-3">
                        <label for="name" class="form-label">Event Name</label>
                        <input
                            id="name"
                            v-model="event.title"
                            type="text"
                            class="form-control"
                            placeholder="Insert Event name"
                            :class="{
                                'is-invalid': submitted && !event.title,
                            }"
                        />
                    </div>
                </b-col>
                <b-col cols="12">
                    <div class="mb-3">
                        <label class="form-label">Event Date</label>
                        <div class="input-group">
                            <flat-pickr
                                placeholder="Select date"
                                v-model="event.calendardates"
                                :config="timeConfig"
                                class="form-control flatpickr-input"
                                id="caledate"
                                :class="{
                                    'is-invalid':
                                        submitted && !event.calendardates,
                                }"
                            ></flat-pickr>
                            <span class="input-group-text"
                                ><i class="ri-calendar-event-line"></i
                            ></span>
                        </div>
                    </div>
                </b-col>
                <b-col cols="12">
                    <div class="mb-3">
                        <label for="event-location" class="form-label"
                            >Location</label
                        >
                        <div>
                            <input
                                type="text"
                                v-model="event.location"
                                class="form-control"
                                name="event-location"
                                id="event-location"
                                placeholder="Event location"
                                :class="{
                                    'is-invalid': submitted && !event.location,
                                }"
                            />
                        </div>
                    </div>
                </b-col>
                <b-col cols="12">
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea
                            class="form-control"
                            v-model="event.description"
                            id="event-description"
                            placeholder="Enter a description"
                            rows="3"
                            spellcheck="false"
                            :class="{
                                'is-invalid': submitted && !event.description,
                            }"
                        ></textarea>
                    </div>
                </b-col>
                <b-col cols="12">
                    <div class="mb-3">
                        <label class="form-label">Type</label>
                        <select
                            v-model="event.type"
                            class="form-control"
                            name="type"
                            :class="{
                                'is-invalid': submitted && !event.type,
                            }"
                        >
                            <option
                                v-for="option in categories"
                                :key="option.backgroundColor"
                                :value="`${option.value}`"
                            >
                                {{ option.name }}
                            </option>
                        </select>
                    </div>
                </b-col>
            </b-row>

            <div class="text-end pt-3">
                <b-button
                    class="ms-1"
                    variant="subtle-danger"
                    @click="deleteEvent"
                    v-if="this.dataEdit"
                    >Delete</b-button
                >
                <b-button type="submit" variant="success" class="ms-1">
                    {{ this.dataEdit ? "Update Event" : "Add Event" }}
                </b-button>
            </div>
        </form>
    </b-modal>

    <b-modal
        v-model="eventModal"
        :title="this.event.title"
        title-class="text-black font-18"
        hide-footer
        body-class="p-4"
        header-class="p-3 bg-info-subtle"
        class="v-modal-custom"
        centered
    >
        <div class="text-end">
            <b-link
                href="#"
                class="btn btn-sm btn-subtle-primary"
                id="edit-event-btn"
                @click="editbtn"
                >Edit</b-link
            >
        </div>
        <div class="event-details">
            <div class="d-flex mb-2">
                <div class="flex-grow-1 d-flex align-items-center">
                    <div class="flex-shrink-0 me-3">
                        <i class="ri-calendar-event-line text-muted fs-16"></i>
                    </div>
                    <div class="flex-grow-1">
                        <h6
                            class="d-block fw-semibold mb-0"
                            id="event-start-date-tag"
                        >
                            {{ this.event.date }}
                        </h6>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center mb-2">
                <div class="flex-shrink-0 me-3">
                    <i class="ri-time-line text-muted fs-16"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="d-block fw-semibold mb-0">
                        <span id="event-timepicker1-tag"></span> -
                        <span id="event-timepicker2-tag"></span>
                    </h6>
                </div>
            </div>
            <div class="d-flex align-items-center mb-2">
                <div class="flex-shrink-0 me-3">
                    <i class="ri-map-pin-line text-muted fs-16"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="d-block fw-semibold mb-0">
                        <span id="event-location-tag">
                            {{ this.event.location || "No Location" }}
                        </span>
                    </h6>
                </div>
            </div>
            <div class="d-flex mb-3">
                <div class="flex-shrink-0 me-3">
                    <i class="ri-discuss-line text-muted fs-16"></i>
                </div>
                <div class="flex-grow-1">
                    <p
                        class="d-block text-muted mb-0"
                        id="event-description-tag"
                    >
                        {{ this.event.description || "N.A." }}
                    </p>
                </div>
            </div>
        </div>
        <div class="hstack gap-2 justify-content-end">
            <button
                type="button"
                class="btn btn-subtle-danger"
                id="btn-delete-event"
                @click="deleteEvent"
            >
                <i class="ri-close-line align-bottom"></i> Delete
            </button>
        </div>
    </b-modal>
</template>
