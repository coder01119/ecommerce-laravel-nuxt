<script>
import api from "../utils/api";

export default {
    data() {
        return {
            settings: {
                minScrollbarLength: 60,
            },
            orderCounts: {
                count5678: 0,
                count34: 0,
                count012: 0,
                countM2: 0,
                countUnpaid: 0,
            },
        };
    },
    watch: {
        $route: {
            handler: "onRoutechange",
            immediate: true,
            deep: true,
        },
    },
    async mounted() {
        await this.getOrderCounts();
        if (document.querySelectorAll(".navbar-nav .collapse")) {
            let collapses = document.querySelectorAll(".navbar-nav .collapse");

            collapses.forEach((collapse) => {
                // Hide sibling collapses on `show.bs.collapse`
                collapse.addEventListener("show.bs.collapse", (e) => {
                    e.stopPropagation();
                    let closestCollapse =
                        collapse.parentElement.closest(".collapse");
                    if (closestCollapse) {
                        let siblingCollapses =
                            closestCollapse.querySelectorAll(".collapse");
                        siblingCollapses.forEach((siblingCollapse) => {
                            if (siblingCollapse.classList.contains("show")) {
                                siblingCollapse.classList.remove("show");
                                siblingCollapse.parentElement.firstChild.setAttribute(
                                    "aria-expanded",
                                    "false"
                                );
                            }
                        });
                    } else {
                        let getSiblings = (elem) => {
                            // Setup siblings array and get the first sibling
                            let siblings = [];
                            let sibling = elem.parentNode.firstChild;
                            // Loop through each sibling and push to the array
                            while (sibling) {
                                if (
                                    sibling.nodeType === 1 &&
                                    sibling !== elem
                                ) {
                                    siblings.push(sibling);
                                }
                                sibling = sibling.nextSibling;
                            }
                            return siblings;
                        };
                        let siblings = getSiblings(collapse.parentElement);
                        siblings.forEach((item) => {
                            if (item.childNodes.length > 2) {
                                item.firstElementChild.setAttribute(
                                    "aria-expanded",
                                    "false"
                                );
                                item.firstElementChild.classList.remove(
                                    "active"
                                );
                            }
                            let ids = item.querySelectorAll("*[id]");
                            ids.forEach((item1) => {
                                item1.classList.remove("show");
                                item1.parentElement.firstChild.setAttribute(
                                    "aria-expanded",
                                    "false"
                                );
                                item1.parentElement.firstChild.classList.remove(
                                    "active"
                                );
                                if (item1.childNodes.length > 2) {
                                    let val = item1.querySelectorAll("ul li a");

                                    val.forEach((subitem) => {
                                        if (
                                            subitem.hasAttribute(
                                                "aria-expanded"
                                            )
                                        )
                                            subitem.setAttribute(
                                                "aria-expanded",
                                                "false"
                                            );
                                    });
                                }
                            });
                        });
                    }
                });

                // Hide nested collapses on `hide.bs.collapse`
                collapse.addEventListener("hide.bs.collapse", (e) => {
                    e.stopPropagation();
                    let childCollapses = collapse.querySelectorAll(".collapse");
                    childCollapses.forEach((childCollapse) => {
                        let childCollapseInstance = childCollapse;
                        childCollapseInstance.classList.remove("show");
                        childCollapseInstance.parentElement.firstChild.setAttribute(
                            "aria-expanded",
                            "false"
                        );
                    });
                });
            });
        }
    },

    computed: {
        isAdmin() {
            const user = JSON.parse(sessionStorage.getItem("user"));

            return user?.role == "admin";
        },
    },

    methods: {
        onRoutechange(ele) {
            this.initActiveMenu(ele.href);
            setTimeout(() => {
                const sidebarMenu = document.getElementById("navbar-nav");
                if (sidebarMenu) {
                    const activeMenu =
                        sidebarMenu.querySelector(".nav-item .active");
                    const offset = activeMenu ? activeMenu.offsetTop : 0;
                    if (offset > 300) {
                        const verticalMenu =
                            document.getElementsByClassName("app-menu")[0] ||
                            "";
                        if (
                            verticalMenu &&
                            verticalMenu.querySelector(
                                ".simplebar-content-wrapper"
                            )
                        ) {
                            // if (offset === 330) {
                            //     verticalMenu.querySelector(
                            //         ".simplebar-content-wrapper"
                            //     ).scrollTop = offset + 85;
                            // } else {
                            //     verticalMenu.querySelector(
                            //         ".simplebar-content-wrapper"
                            //     ).scrollTop = offset;
                            // }
                        }
                    }
                }
            }, 500);
        },

        initActiveMenu(ele) {
            setTimeout(() => {
                if (document.querySelector("#navbar-nav")) {
                    let a = document
                        .querySelector("#navbar-nav")
                        .querySelector('[href="' + ele + '"]');
                    if (a) {
                        var activeItem = document.querySelector(
                            "#navbar-nav .active"
                        );
                        // Remove the "active" class if the element is found
                        if (activeItem) {
                            activeItem.classList.remove("active");
                        }

                        a.classList.add("active");

                        let parentCollapseDiv = a.closest(
                            ".collapse.menu-dropdown"
                        );
                        if (parentCollapseDiv) {
                            parentCollapseDiv.classList.add("show");
                            parentCollapseDiv.parentElement.children[0].classList.add(
                                "active"
                            );
                            parentCollapseDiv.parentElement.children[0].setAttribute(
                                "aria-expanded",
                                "true"
                            );
                            if (
                                parentCollapseDiv.parentElement.closest(
                                    ".collapse.menu-dropdown"
                                )
                            ) {
                                parentCollapseDiv.parentElement
                                    .closest(".collapse")
                                    .classList.add("show");
                                if (
                                    parentCollapseDiv.parentElement.closest(
                                        ".collapse"
                                    ).previousElementSibling
                                )
                                    parentCollapseDiv.parentElement
                                        .closest(".collapse")
                                        .previousElementSibling.classList.add(
                                            "active"
                                        );
                                const grandparent =
                                    parentCollapseDiv.parentElement
                                        .closest(".collapse")
                                        .previousElementSibling.parentElement.closest(
                                            ".collapse"
                                        );
                                if (
                                    grandparent &&
                                    grandparent &&
                                    grandparent.previousElementSibling
                                ) {
                                    grandparent.previousElementSibling.classList.add(
                                        "active"
                                    );
                                    grandparent.classList.add("show");
                                }
                            }
                        }
                    }
                }
            }, 0);
        },

        async getOrderCounts() {
            const getOrders = async ({
                offsets,
                offsets_lte,
                status_not_in,
                status_in,
                sort_by,
                sort_by_value,
                payment_status,
            }) => {
                const offsetsQuery = offsets
                    ? "&start_date_offsets=" + offsets
                    : "";

                const offsets_lteQuery = offsets_lte
                    ? "&start_date_offsets_lte=" + offsets_lte
                    : "";

                const status_not_inQuery = status_not_in
                    ? "&status_not_in=" + status_not_in
                    : "";

                const status_inQuery = status_in
                    ? "&status_in=" + status_in
                    : "";

                const sortByQuery = sort_by ? "&sort_by=" + sort_by : "";
                const sortQueryValue = sort_by_value
                    ? "&sort_by_value=" + sort_by_value
                    : "";

                const paymentStatusQuery =
                    payment_status !== undefined && payment_status !== null
                        ? "&payment_status=" + payment_status
                        : "";

                const res = await api.get(
                    `/orders?limit=10&page=1${offsetsQuery}${offsets_lteQuery}${status_not_inQuery}${status_inQuery}${sortByQuery}${sortQueryValue}${paymentStatusQuery}`
                );
                return res.data.total;
            };
            this.orderCounts.count5678 = await getOrders({
                offsets: "5,6,7,8",
                status_not_in: "19,20,21",
            });
            this.orderCounts.count34 = await getOrders({
                offsets: "3,4",
                status_not_in: "19,20,21",
            });
            this.orderCounts.count012 = await getOrders({
                offsets: "0,1,2",
                status_not_in: "19,20,21",
            });
            this.orderCounts.countM2 = await getOrders({
                offsets_lte: "-2",
                status_not_in: "5,10,11,19,20,21",
                sort_by: "date_end",
                sort_by_value: "asc",
            });
            this.orderCounts.countUnpaid = await getOrders({
                payment_status: 0,
                sort_by: "date_start",
                sort_by_value: "asc",
                status_not_in: "10,19,20,21",
            });
        },
    },
};
</script>

<template>
    <b-container fluid>
        <div id="two-column-menu"></div>

        <ul class="navbar-nav h-100" id="navbar-nav">
            <li class="nav-item">
                <router-link to="/" class="nav-link menu-link">
                    <i class="ph-gauge"></i>
                    <span data-key="t-home">{{ $t("t-home") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/order-calendar" class="nav-link menu-link">
                    <i class="ph-calendar"></i>
                    <span data-key="t-order-calendar">{{
                        $t("t-order-calendar")
                    }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <b-link
                    href="#sidebarOrders"
                    class="nav-link menu-link"
                    data-bs-toggle="collapse"
                    role="button"
                    aria-expanded="false"
                    aria-controls="sidebarOrders"
                >
                    <i class="ph-list"></i>
                    <span data-key="t-orders">{{ $t("t-orders") }}</span>
                </b-link>
                <div class="menu-dropdown" id="sidebarOrders">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <router-link to="/orders" class="nav-link">
                                All
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?offsets=5,6,7,8&status_not_in=19,20,21"
                                class="nav-link"
                                data-key="t-d56"
                            >
                                5, 6, 7 or 8 days before
                                <span
                                    class="badge bg-danger"
                                    v-if="orderCounts.count5678 > 0"
                                >
                                    {{ orderCounts.count5678 }}
                                </span>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?offsets=3,4&status_not_in=19,20,21"
                                class="nav-link"
                                data-key="t-d34"
                            >
                                3 or 4 days before
                                <span
                                    class="badge bg-danger"
                                    v-if="orderCounts.count34 > 0"
                                >
                                    {{ orderCounts.count34 }}
                                </span>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?offsets=0,1,2&status_not_in=19,20,21"
                                class="nav-link"
                                data-key="t-d12"
                            >
                                Today, 1 or 2 days before
                                <span
                                    class="badge bg-danger"
                                    v-if="orderCounts.count012 > 0"
                                >
                                    {{ orderCounts.count012 }}
                                </span>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?offsets_lte=-2&status_not_in=5,10,11,19,20,21&sort_by=date_end&sort_by_value=asc"
                                class="nav-link"
                                data-key="t-d-2"
                            >
                                More than 2 days after
                                <span
                                    class="badge bg-danger"
                                    v-if="orderCounts.countM2 > 0"
                                >
                                    {{ orderCounts.countM2 }}
                                </span>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?payment_status=0&status_not_in=10,19,20,21&sort_by=date_start&sort_by_value=asc"
                                class="nav-link"
                                data-key="t-d-2"
                            >
                                Unpaid orders
                                <span
                                    class="badge bg-danger"
                                    v-if="orderCounts.countUnpaid > 0"
                                >
                                    {{ orderCounts.countUnpaid }}
                                </span>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?status_in=20&status_not_in=21&sort_by=date_start&sort_by_value=asc"
                                class="nav-link"
                                data-key="t-d-2"
                            >
                                Probleem pakketten
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/orders?status_in=21&sort_by=date_start&sort_by_value=asc"
                                class="nav-link"
                                data-key="t-d-2"
                            >
                                Vermisten pakketten
                            </router-link>
                        </li>
                    </ul>
                </div>
            </li>

            <li class="nav-item">
                <router-link to="/handle-order" class="nav-link menu-link">
                    <i class="ph ph-hand"></i>
                    <span data-key="t-handle-order">
                        {{ $t("t-handle-order") }}
                    </span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/requests" class="nav-link menu-link">
                    <i class="ph ph-question"></i>
                    <span data-key="t-requests">
                        {{ $t("t-requests") }}
                    </span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/quotes" class="nav-link menu-link">
                    <i class="ph ph-article"></i>
                    <span data-key="t-quotes">{{ $t("t-quotes") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/customers" class="nav-link menu-link">
                    <i class="ph-users-three"></i>
                    <span data-key="t-customers">{{ $t("t-customers") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/products" class="nav-link menu-link">
                    <i class="ph-storefront"></i>
                    <span data-key="t-products">{{ $t("t-products") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/bundles" class="nav-link menu-link">
                    <i class="ph-package"></i>
                    <span data-key="t-bundles">{{ $t("t-bundles") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/stocks" class="nav-link menu-link">
                    <i class="ph-stack"></i>
                    <span data-key="t-stocks">{{ $t("t-stocks") }}</span>
                </router-link>
            </li>

            <li class="nav-item">
                <router-link to="/coupons" class="nav-link menu-link">
                    <i class="ph-percent"></i>
                    <span data-key="t-coupons">{{ $t("t-coupons") }}</span>
                </router-link>
            </li>

            <li class="nav-item" v-if="isAdmin">
                <b-link href="/users/" class="nav-link menu-link">
                    <i class="ph ph-user-gear"></i>
                    <span data-key="t-users">{{ $t("t-users") }}</span>
                </b-link>
            </li>

            <li class="nav-item">
                <b-link
                    href="#sidebarSettings"
                    class="nav-link menu-link"
                    data-bs-toggle="collapse"
                    role="button"
                    aria-expanded="false"
                    aria-controls="sidebarSettings"
                >
                    <i class="ph-gear"></i>
                    <span data-key="t-settings">{{ $t("t-settings") }}</span>
                </b-link>
                <div class="menu-dropdown" id="sidebarSettings">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <router-link
                                to="/settings/product-categories"
                                class="nav-link"
                                data-key="t-product-categories"
                            >
                                {{ $t("t-product-categories") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/product-attributes"
                                class="nav-link"
                                data-key="t-product-attributes"
                            >
                                {{ $t("t-product-attributes") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/order-statuses"
                                class="nav-link"
                                data-key="t-order-statuses"
                            >
                                {{ $t("t-order-statuses") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/shipping-methods"
                                class="nav-link"
                                data-key="t-shipping-methods"
                            >
                                {{ $t("t-shipping-methods") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/payment-methods"
                                class="nav-link"
                                data-key="t-payment-methods"
                            >
                                {{ $t("t-payment-methods") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/integrations"
                                class="nav-link"
                                data-key="t-integrations"
                            >
                                {{ $t("t-integrations") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/printers"
                                class="nav-link"
                                data-key="t-printers"
                            >
                                {{ $t("t-printers") }}
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link
                                to="/settings/emails"
                                class="nav-link"
                                data-key="t-emails"
                            >
                                {{ $t("t-emails") }}
                            </router-link>
                        </li>
                    </ul>
                </div>
            </li>

            <div style="display: none">
                <li class="menu-title">
                    <span data-key="t-menu">{{ $t("t-menu") }}</span>
                </li>
                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarDashboards"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarDashboards"
                    >
                        <i class="ph-gauge"></i>
                        <span data-key="t-dashboards">{{
                            $t("t-dashboards")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarDashboards">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/dashboard/analytics"
                                    class="nav-link"
                                    data-key="t-analytics"
                                >
                                    {{ $t("t-analytics") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/dashboard/crm"
                                    class="nav-link"
                                    data-key="t-crm"
                                >
                                    {{ $t("t-crm") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/"
                                    class="nav-link"
                                    data-key="t-ecommerce"
                                >
                                    {{ $t("t-ecommerce") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/dashboard/learning"
                                    class="nav-link"
                                    data-key="t-learning"
                                >
                                    {{ $t("t-learning") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/dashboard/real-estate"
                                    class="nav-link"
                                    data-key="t-real-estate"
                                >
                                    {{ $t("t-real-estate") }}
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span data-key="t-apps">{{ $t("t-apps") }}</span>
                </li>

                <li class="nav-item">
                    <router-link to="/calendar" class="nav-link menu-link">
                        <i class="ph-calendar"></i>
                        <span data-key="t-calendar">{{
                            $t("t-calendar")
                        }}</span>
                    </router-link>
                </li>

                <li class="nav-item">
                    <router-link to="/chat" class="nav-link menu-link">
                        <i class="ph-chats"></i>
                        <span data-key="t-chat">{{ $t("t-chat") }}</span>
                    </router-link>
                </li>

                <li class="nav-item">
                    <router-link to="/email" class="nav-link menu-link">
                        <i class="ph-envelope"></i>
                        <span data-key="t-email">{{ $t("t-email") }}</span>
                    </router-link>
                </li>

                <li class="nav-item">
                    <b-link
                        href="#sidebarEcommerce"
                        class="nav-link menu-link collapsed"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarEcommerce"
                    >
                        <i class="ph-storefront"></i>
                        <span data-key="t-ecommerce">
                            {{ $t("t-ecommerce") }}
                        </span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarEcommerce">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/products"
                                    class="nav-link"
                                    data-key="t-products"
                                >
                                    {{ $t("t-products") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/products-grid"
                                    class="nav-link"
                                    data-key="t-products-grid"
                                >
                                    {{ $t("t-products-grid") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/product-details"
                                    class="nav-link"
                                    data-key="t-products-Details"
                                >
                                    {{ $t("t-products-Details") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/add-product"
                                    class="nav-link"
                                    data-key="t-create-product"
                                >
                                    {{ $t("t-create-product") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/orders"
                                    class="nav-link"
                                    data-key="t-orders"
                                    >{{ $t("t-orders") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/order-overview"
                                    class="nav-link"
                                    data-key="t-order-overview"
                                    >{{ $t("t-order-overview") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/customers"
                                    class="nav-link"
                                    data-key="t-customers"
                                >
                                    {{ $t("t-customers") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/cart"
                                    class="nav-link"
                                    data-key="t-shopping-cart"
                                >
                                    {{ $t("t-shopping-cart") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/checkout"
                                    class="nav-link"
                                    data-key="t-checkout"
                                >
                                    {{ $t("t-checkout") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/sellers"
                                    class="nav-link"
                                    data-key="t-sellers"
                                >
                                    {{ $t("t-sellers") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/ecommerce/seller-overview"
                                    class="nav-link"
                                    data-key="t-sellers-overview"
                                >
                                    {{ $t("t-sellers-overview") }}
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <router-link to="/file-manager" class="nav-link menu-link">
                        <i class="ph-folder-open"></i>
                        <span data-key="t-file-manager">
                            {{ $t("t-file-manager") }}
                        </span>
                    </router-link>
                </li>

                <li class="nav-item">
                    <b-link
                        href="#sidebarLearning"
                        class="nav-link menu-link collapsed"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarLearning"
                    >
                        <i class="ph-graduation-cap"></i>
                        <span data-key="t-learning">
                            {{ $t("t-learning") }}
                        </span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarLearning">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarCourses"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarCourses"
                                    data-key="t-courses"
                                >
                                    {{ $t("t-courses") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarCourses"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/learning/list"
                                                class="nav-link"
                                                data-key="t-list-view"
                                            >
                                                {{ $t("t-list-view") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/learning/grid"
                                                class="nav-link"
                                                data-key="t-grid-view"
                                            >
                                                {{ $t("t-grid-view") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/learning/category"
                                                class="nav-link"
                                                data-key="t-category"
                                            >
                                                {{ $t("t-category") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/learning/overview"
                                                class="nav-link"
                                                data-key="t-overview"
                                            >
                                                {{ $t("t-overview") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/learning/create"
                                                class="nav-link"
                                                data-key="t-create-course"
                                            >
                                                {{ $t("t-create-course") }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarStudent"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarStudent"
                                    data-key="t-students"
                                >
                                    {{ $t("t-students") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarStudent"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/student/subscriptions"
                                                class="nav-link"
                                                data-key="t-my-subscriptions"
                                            >
                                                {{ $t("t-my-subscriptions") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/student/courses"
                                                class="nav-link"
                                                data-key="t-my-courses"
                                            >
                                                {{ $t("t-my-courses") }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarInstructors"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarInstructors"
                                    data-key="t-instructors"
                                >
                                    {{ $t("t-instructors") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarInstructors"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/instructors/list"
                                                class="nav-link"
                                                data-key="t-list-view"
                                                >{{
                                                    $t("t-list-view")
                                                }}</router-link
                                            >
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/instructors/grid"
                                                class="nav-link"
                                                data-key="t-grid-view"
                                                >{{
                                                    $t("t-grid-view")
                                                }}</router-link
                                            >
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/instructors/overview"
                                                class="nav-link"
                                                data-key="t-overview"
                                                >{{
                                                    $t("t-overview")
                                                }}</router-link
                                            >
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/instructors/create"
                                                class="nav-link"
                                                data-key="t-create-instructors"
                                                >{{
                                                    $t("t-create-instructors")
                                                }}</router-link
                                            >
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        href="#sidebarInvoices"
                        class="nav-link menu-link collapsed"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarInvoices"
                    >
                        <i class="ph-file-text"></i>
                        <span data-key="t-invoices">{{
                            $t("t-invoices")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarInvoices">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/invoices/list"
                                    class="nav-link"
                                    data-key="t-list-view"
                                    >{{ $t("t-list-view") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/invoices/overview"
                                    class="nav-link"
                                    data-key="t-overview"
                                    >{{ $t("t-overview") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/invoices/create"
                                    class="nav-link"
                                    data-key="t-create-invoice"
                                    >{{ $t("t-create-invoice") }}
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        href="#sidebarTickets"
                        class="nav-link menu-link collapsed"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarTickets"
                    >
                        <i class="ph-ticket"></i>
                        <span data-key="t-support-tickets">{{
                            $t("t-support-tickets")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarTickets">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/tickets/list"
                                    class="nav-link"
                                    data-key="t-list-view"
                                    >{{ $t("t-list-view") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/tickets/overview"
                                    class="nav-link"
                                    data-key="t-overview"
                                    >{{ $t("t-overview") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        href="#sidebarRealeEstate"
                        class="nav-link menu-link collapsed"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarRealeEstate"
                    >
                        <i class="ph-buildings"></i>
                        <span data-key="t-real-estate">{{
                            $t("t-real-estate")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarRealeEstate">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/grid"
                                    class="nav-link"
                                    data-key="t-listing-grid"
                                    >{{ $t("t-listing-grid") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/list"
                                    class="nav-link"
                                    data-key="t-listing-list"
                                    >{{ $t("t-listing-list") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/map"
                                    class="nav-link"
                                    data-key="t-listing-map"
                                    >{{ $t("t-listing-map") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/property-overview"
                                    class="nav-link"
                                    data-key="t-property-overview"
                                    >{{
                                        $t("t-property-overview")
                                    }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarAgent"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarAgent"
                                    data-key="t-agent"
                                >
                                    {{ $t("t-agent") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarAgent"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/real-estate-agent/list"
                                                class="nav-link"
                                                data-key="t-list-view"
                                            >
                                                {{ $t("t-list-view") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/real-estate-agent/grid"
                                                class="nav-link"
                                                data-key="t-grid-view"
                                            >
                                                {{ $t("t-grid-view") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/real-estate-agent/overview"
                                                class="nav-link"
                                                data-key="t-overview"
                                            >
                                                {{ $t("t-overview") }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarAgencies"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarAgencies"
                                    data-key="t-agencies"
                                >
                                    {{ $t("t-agencies") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarAgencies"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/real-estate-agencies/list"
                                                class="nav-link"
                                                data-key="t-list-view"
                                            >
                                                {{ $t("t-list-view") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/real-estate-agencies/overview"
                                                class="nav-link"
                                                data-key="t-overview"
                                            >
                                                {{ $t("t-overview") }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/add-properties"
                                    class="nav-link"
                                    data-key="t-add-property"
                                    >{{ $t("t-add-property") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/real-estate/earnings"
                                    class="nav-link"
                                    data-key="t-earnings"
                                    >{{ $t("t-earnings") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span data-key="t-pages">{{ $t("t-pages") }}</span>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarAuth"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarAuth"
                    >
                        <i class="ph-user-circle"></i>
                        <span data-key="t-authentication">{{
                            $t("t-authentication")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarAuth">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/auth/signin"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-signin"
                                >
                                    {{ $t("t-signin") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/auth/signup"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-signup"
                                >
                                    {{ $t("t-signup") }}
                                </router-link>
                            </li>

                            <li class="nav-item">
                                <router-link
                                    to="/auth/pass-reset"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-password-reset"
                                >
                                    {{ $t("t-password-reset") }}
                                </router-link>
                            </li>

                            <li class="nav-item">
                                <router-link
                                    to="/auth/pass-change"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-password-create"
                                >
                                    {{ $t("t-password-create") }}
                                </router-link>
                            </li>

                            <li class="nav-item">
                                <router-link
                                    to="/auth/lockscreen"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-lock-screen"
                                >
                                    {{ $t("t-lock-screen") }}
                                </router-link>
                            </li>

                            <li class="nav-item">
                                <router-link
                                    to="/auth/logout"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-logout"
                                >
                                    {{ $t("t-logout") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/auth/success-msg"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-success-message"
                                >
                                    {{ $t("t-success-message") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/auth/twostep"
                                    class="nav-link"
                                    role="button"
                                    data-key="t-two-step-verification"
                                >
                                    {{ $t("t-two-step-verification") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarErrors"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarErrors"
                                    data-key="t-errors"
                                >
                                    {{ $t("t-errors") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarErrors"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="/auth/404"
                                                class="nav-link"
                                                data-key="t-404-error"
                                            >
                                                {{ $t("t-404-error") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/auth/500"
                                                class="nav-link"
                                                data-key="t-500"
                                            >
                                                {{ $t("t-500") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/auth/503"
                                                class="nav-link"
                                                data-key="t-503"
                                            >
                                                {{ $t("t-503") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <router-link
                                                to="/auth/offline"
                                                class="nav-link"
                                                data-key="t-offline-page"
                                            >
                                                {{ $t("t-offline-page") }}
                                            </router-link>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarPages"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarPages"
                    >
                        <i class="ph-address-book"></i>
                        <span data-key="t-pages">{{ $t("t-pages") }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarPages">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/pages/starter"
                                    class="nav-link"
                                    data-key="t-starter"
                                >
                                    {{ $t("t-starter") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/profile"
                                    class="nav-link"
                                    data-key="t-profile"
                                >
                                    {{ $t("t-profile") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/profile-settings"
                                    class="nav-link"
                                    data-key="t-profile-setting"
                                >
                                    {{ $t("t-profile-setting") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/contacts"
                                    class="nav-link"
                                    data-key="t-contacts"
                                >
                                    {{ $t("t-contacts") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/timeline"
                                    class="nav-link"
                                    data-key="t-timeline"
                                >
                                    {{ $t("t-timeline") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/faqs"
                                    class="nav-link"
                                    data-key="t-faqs"
                                >
                                    {{ $t("t-faqs") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/pricing"
                                    class="nav-link"
                                    data-key="t-pricing"
                                >
                                    {{ $t("t-pricing") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/maintenance"
                                    class="nav-link"
                                    data-key="t-maintenance"
                                >
                                    {{ $t("t-maintenance") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/coming-soon"
                                    class="nav-link"
                                    data-key="t-coming-soon"
                                >
                                    {{ $t("t-coming-soon") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/privacy-policy"
                                    class="nav-link"
                                    data-key="t-privacy-policy"
                                >
                                    {{ $t("t-privacy-policy") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/pages/term-conditions"
                                    class="nav-link"
                                    data-key="t-term-conditions"
                                >
                                    {{ $t("t-term-conditions") }}
                                </router-link>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title">
                    <i class="ri-more-fill"></i>
                    <span data-key="t-components">
                        {{ $t("t-components") }}
                    </span>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarUI"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarUI"
                    >
                        <i class="ph-bandaids"></i>
                        <span data-key="t-bootstrap-ui">
                            {{ $t("t-bootstrap-ui") }}
                        </span>
                    </b-link>
                    <div
                        class="collapse menu-dropdown mega-dropdown-menu"
                        id="sidebarUI"
                    >
                        <b-row>
                            <b-col lg="4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/alerts"
                                            class="nav-link"
                                            data-key="t-alerts"
                                            >{{ $t("t-alerts") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/badges"
                                            class="nav-link"
                                            data-key="t-badges"
                                            >{{ $t("t-badges") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/buttons"
                                            class="nav-link"
                                            data-key="t-buttons"
                                            >{{ $t("t-buttons") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/colors"
                                            class="nav-link"
                                            data-key="t-colors"
                                            >{{ $t("t-colors") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/cards"
                                            class="nav-link"
                                            data-key="t-cards"
                                        >
                                            {{ $t("t-cards") }}
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/carousel"
                                            class="nav-link"
                                            data-key="t-carousel"
                                        >
                                            {{ $t("t-carousel") }}
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/dropdowns"
                                            class="nav-link"
                                            data-key="t-dropdowns"
                                        >
                                            {{ $t("t-dropdowns") }}
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/grid"
                                            class="nav-link"
                                            data-key="t-grid"
                                            >{{ $t("t-grid") }}</router-link
                                        >
                                    </li>
                                </ul>
                            </b-col>
                            <b-col lg="4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/images"
                                            class="nav-link"
                                            data-key="t-images"
                                            >{{ $t("t-images") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/tabs"
                                            class="nav-link"
                                            data-key="t-tabs"
                                            >{{ $t("t-tabs") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/accordions"
                                            class="nav-link"
                                            data-key="t-accordion-collapse"
                                            >{{
                                                $t("t-accordion-collapse")
                                            }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/modals"
                                            class="nav-link"
                                            data-key="t-modals"
                                            >{{ $t("t-modals") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/offcanvas"
                                            class="nav-link"
                                            data-key="t-offcanvas"
                                            >{{
                                                $t("t-offcanvas")
                                            }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/placeholders"
                                            class="nav-link"
                                            data-key="t-placeholders"
                                        >
                                            {{ $t("t-placeholders") }}
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/progress"
                                            class="nav-link"
                                            data-key="t-progress"
                                        >
                                            {{ $t("t-progress") }}
                                        </router-link>
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/notifications"
                                            class="nav-link"
                                            data-key="t-notifications"
                                        >
                                            {{ $t("t-notifications") }}
                                        </router-link>
                                    </li>
                                </ul>
                            </b-col>
                            <b-col lg="4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/media"
                                            class="nav-link"
                                            data-key="t-media-object"
                                            >{{
                                                $t("t-media-object")
                                            }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/embed-video"
                                            class="nav-link"
                                            data-key="t-embed-video"
                                            >{{
                                                $t("t-embed-video")
                                            }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/typography"
                                            class="nav-link"
                                            data-key="t-typography"
                                            >{{
                                                $t("t-typography")
                                            }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/lists"
                                            class="nav-link"
                                            data-key="t-lists"
                                            >{{ $t("t-lists") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/links"
                                            class="nav-link"
                                            data-key="t-links"
                                            >{{ $t("t-links") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/general"
                                            class="nav-link"
                                            data-key="t-general"
                                            >{{ $t("t-general") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/utilities"
                                            class="nav-link"
                                            data-key="t-utilities"
                                            >{{
                                                $t("t-utilities")
                                            }}</router-link
                                        >
                                    </li>
                                </ul>
                            </b-col>
                        </b-row>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarAdvanceUI"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarAdvanceUI"
                    >
                        <i class="ph-stack-simple"></i>
                        <span data-key="t-advance-ui">{{
                            $t("t-advance-ui")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarAdvanceUI">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/advance-ui/sweetalerts"
                                    class="nav-link"
                                    data-key="t-sweet-alerts"
                                    >{{ $t("t-sweet-alerts") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/advance-ui/scrollbar"
                                    class="nav-link"
                                    data-key="t-scrollbar"
                                    >{{ $t("t-scrollbar") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/advance-ui/swiper"
                                    class="nav-link"
                                    data-key="t-swiper-slider"
                                    >{{ $t("t-swiper-slider") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/advance-ui/ratings"
                                    class="nav-link"
                                    data-key="t-ratings"
                                    >{{ $t("t-ratings") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/advance-ui/highlight"
                                    class="nav-link"
                                    data-key="t-highlight"
                                    >{{ $t("t-highlight") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#customUI"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="customUI"
                    >
                        <i class="ph-wrench"></i>
                        <span data-key="t-custom-ui">{{
                            $t("t-custom-ui")
                        }}</span>
                        <span
                            class="badge badge-pill bg-danger"
                            data-key="t-custom"
                            >{{ $t("t-custom") }}</span
                        >
                    </b-link>
                    <div class="collapse menu-dropdown" id="customUI">
                        <b-row>
                            <b-col lg="4">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/ribbons"
                                            class="nav-link"
                                            data-key="t-ribbons"
                                            >{{ $t("t-ribbons") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/profile"
                                            class="nav-link"
                                            data-key="t-profile"
                                            >{{ $t("t-profile") }}</router-link
                                        >
                                    </li>
                                    <li class="nav-item">
                                        <router-link
                                            to="/ui/counter"
                                            class="nav-link"
                                            data-key="t-counter"
                                            >{{ $t("t-counter") }}</router-link
                                        >
                                    </li>
                                </ul>
                            </b-col>
                        </b-row>
                    </div>
                </li>

                <li class="nav-item">
                    <router-link class="nav-link menu-link" to="/widgets">
                        <i class="ph-paint-brush-broad"></i>
                        <span data-key="t-widgets">{{ $t("t-widgets") }}</span>
                    </router-link>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarForms"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarForms"
                    >
                        <i class="ri-file-list-3-line"></i>
                        <span data-key="t-forms">{{ $t("t-forms") }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarForms">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/forms/elements"
                                    class="nav-link"
                                    data-key="t-basic-elements"
                                    >{{ $t("t-basic-elements") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/select"
                                    class="nav-link"
                                    data-key="t-form-select"
                                    >{{ $t("t-form-select") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/checkboxs-radios"
                                    class="nav-link"
                                    data-key="t-checkboxes-radios"
                                    >{{
                                        $t("t-checkboxes-radios")
                                    }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/pickers"
                                    class="nav-link"
                                    data-key="t-pickers"
                                    >{{ $t("t-pickers") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/masks"
                                    class="nav-link"
                                    data-key="t-input-masks"
                                    >{{ $t("t-input-masks") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/advanced"
                                    class="nav-link"
                                    data-key="t-advanced"
                                    >{{ $t("t-advanced") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/range-sliders"
                                    class="nav-link"
                                    data-key="t-range-slider"
                                    >{{ $t("t-range-slider") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/validation"
                                    class="nav-link"
                                    data-key="t-validation"
                                    >{{ $t("t-validation") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/wizard"
                                    class="nav-link"
                                    data-key="t-wizard"
                                    >{{ $t("t-wizard") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/editors"
                                    class="nav-link"
                                    data-key="t-editors"
                                    >{{ $t("t-editors") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/file-uploads"
                                    class="nav-link"
                                    data-key="t-file-uploads"
                                    >{{ $t("t-file-uploads") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/forms/layouts"
                                    class="nav-link"
                                    data-key="t-form-layouts"
                                    >{{ $t("t-form-layouts") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarTables"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarTables"
                    >
                        <i class="ph-table"></i>
                        <span data-key="t-tables">{{ $t("t-tables") }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarTables">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/tables/basic"
                                    class="nav-link"
                                    data-key="t-basic-tables"
                                    >{{ $t("t-basic-tables") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarCharts"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarCharts"
                    >
                        <i class="ph-chart-pie-slice"></i>
                        <span data-key="t-apexcharts">{{
                            $t("t-apexcharts")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarCharts">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-line"
                                    class="nav-link"
                                    data-key="t-line"
                                    >{{ $t("t-line") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-area"
                                    class="nav-link"
                                    data-key="t-area"
                                    >{{ $t("t-area") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-column"
                                    class="nav-link"
                                    data-key="t-column"
                                    >{{ $t("t-column") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-bar"
                                    class="nav-link"
                                    data-key="t-bar"
                                    >{{ $t("t-bar") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-mixed"
                                    class="nav-link"
                                    data-key="t-mixed"
                                    >{{ $t("t-mixed") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-timeline"
                                    class="nav-link"
                                    data-key="t-timeline"
                                    >{{ $t("t-timeline") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-candlestick"
                                    class="nav-link"
                                    data-key="t-candlstick"
                                    >{{ $t("t-candlstick") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-boxplot"
                                    class="nav-link"
                                    data-key="t-boxplot"
                                    >{{ $t("t-boxplot") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-bubble"
                                    class="nav-link"
                                    data-key="t-bubble"
                                    >{{ $t("t-bubble") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-scatter"
                                    class="nav-link"
                                    data-key="t-scatter"
                                    >{{ $t("t-scatter") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-heatmap"
                                    class="nav-link"
                                    data-key="t-heatmap"
                                    >{{ $t("t-heatmap") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-treemap"
                                    class="nav-link"
                                    data-key="t-treemap"
                                    >{{ $t("t-treemap") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-pie"
                                    class="nav-link"
                                    data-key="t-pie"
                                    >{{ $t("t-pie") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-radialbar"
                                    class="nav-link"
                                    data-key="t-radialbar"
                                    >{{ $t("t-radialbar") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-radar"
                                    class="nav-link"
                                    data-key="t-radar"
                                    >{{ $t("t-radar") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/charts/apex-polar"
                                    class="nav-link"
                                    data-key="t-polar-area"
                                    >{{ $t("t-polar-area") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarIcons"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarIcons"
                    >
                        <i class="ph-traffic-cone"></i>
                        <span data-key="t-icons">{{ $t("t-icons") }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarIcons">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/icons/remix"
                                    class="nav-link"
                                    data-key="t-remix"
                                    >{{ $t("t-remix") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/icons/boxicons"
                                    class="nav-link"
                                    data-key="t-boxicons"
                                    >{{ $t("t-boxicons") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/icons/materialdesign"
                                    class="nav-link"
                                    data-key="t-material-design"
                                    >{{ $t("t-material-design") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/icons/bootstrap"
                                    class="nav-link"
                                    data-key="t-bootstrap"
                                    >{{ $t("t-bootstrap") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/icons/phosphor"
                                    class="nav-link"
                                    data-key="t-phosphor"
                                    >{{ $t("t-phosphor") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link collapsed"
                        href="#sidebarMaps"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarMaps"
                    >
                        <i class="ph-map-trifold"></i>
                        <span data-key="t-maps">{{ $t("t-maps") }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarMaps">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="/maps/google"
                                    class="nav-link"
                                    data-key="t-google"
                                    >{{ $t("t-google") }}</router-link
                                >
                            </li>
                            <li class="nav-item">
                                <router-link
                                    to="/maps/amcharts"
                                    class="nav-link"
                                    data-key="t-amcharts"
                                    >{{ $t("t-amcharts") }}</router-link
                                >
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="nav-item">
                    <b-link
                        class="nav-link menu-link"
                        href="#sidebarMultilevel"
                        data-bs-toggle="collapse"
                        role="button"
                        aria-expanded="false"
                        aria-controls="sidebarMultilevel"
                    >
                        <i class="bi bi-share"></i>
                        <span data-key="t-multi-level">{{
                            $t("t-multi-level")
                        }}</span>
                    </b-link>
                    <div class="collapse menu-dropdown" id="sidebarMultilevel">
                        <ul class="nav nav-sm flex-column">
                            <li class="nav-item">
                                <router-link
                                    to="#"
                                    class="nav-link"
                                    data-key="t-level-1.1"
                                >
                                    {{ $t("t-level-1.1") }}
                                </router-link>
                            </li>
                            <li class="nav-item">
                                <b-link
                                    href="#sidebarAccount"
                                    class="nav-link"
                                    data-bs-toggle="collapse"
                                    role="button"
                                    aria-expanded="false"
                                    aria-controls="sidebarAccount"
                                    data-key="t-level-1.2"
                                >
                                    {{ $t("t-level-1.2") }}
                                </b-link>
                                <div
                                    class="collapse menu-dropdown"
                                    id="sidebarAccount"
                                >
                                    <ul class="nav nav-sm flex-column">
                                        <li class="nav-item">
                                            <router-link
                                                to="#"
                                                class="nav-link"
                                                data-key="t-level-2.1"
                                            >
                                                {{ $t("t-level-2.1") }}
                                            </router-link>
                                        </li>
                                        <li class="nav-item">
                                            <b-link
                                                href="#sidebarCrm"
                                                class="nav-link"
                                                data-bs-toggle="collapse"
                                                role="button"
                                                aria-expanded="false"
                                                aria-controls="sidebarCrm"
                                                data-key="t-level-2.2"
                                            >
                                                {{ $t("t-level-2.2") }}
                                            </b-link>
                                            <div
                                                class="collapse menu-dropdown"
                                                id="sidebarCrm"
                                            >
                                                <ul
                                                    class="nav nav-sm flex-column"
                                                >
                                                    <li class="nav-item">
                                                        <router-link
                                                            to="#"
                                                            class="nav-link"
                                                            data-key="t-level-3.1"
                                                        >
                                                            {{
                                                                $t(
                                                                    "t-level-3.1"
                                                                )
                                                            }}
                                                        </router-link>
                                                    </li>
                                                    <li class="nav-item">
                                                        <router-link
                                                            to="#"
                                                            class="nav-link"
                                                            data-key="t-level-3.2"
                                                        >
                                                            {{
                                                                $t(
                                                                    "t-level-3.2"
                                                                )
                                                            }}
                                                        </router-link>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </li>
            </div>
        </ul>
    </b-container>
</template>
