<script>
import Layout from "../../layouts/main.vue";
import { SimpleBar } from "simplebar-vue3";
import { CountTo } from "vue3-count-to";
import SalesbyCountries from "./SalesbyCountries.vue";
import {
    revenueChart,
    budgetChart,
    payoutsChart,
    trafficSourceChart,
} from "./chartsData1";

import OrderVolume from "./../../components/sections/statistics/order-volume/index.vue";
import OrderCalendar from "./../../components/sections/statistics/order-calendar/index.vue";
import OrderStatistics from "./../../components/sections/statistics/order-statistics/index.vue";
import PopularProducts from "./../../components/sections/statistics/popular-products/index.vue";
import OrderStatuses from "./../../components/sections/statistics/order-statuses/index.vue";

// product imgs
import pImg1 from "../../../images/products/img-1.png";
import pImg2 from "../../../images/products/img-2.png";
import pImg3 from "../../../images/products/img-3.png";
import pImg4 from "../../../images/products/img-4.png";
import pImg5 from "../../../images/products/img-5.png";
import pImg6 from "../../../images/products/img-6.png";

// avatar imgs
import avatar1 from "../../../images/users/avatar-1.jpg";
import avatar2 from "../../../images/users/avatar-2.jpg";
import avatar4 from "../../../images/users/avatar-4.jpg";
import avatar5 from "../../../images/users/avatar-5.jpg";
import avatar6 from "../../../images/users/avatar-6.jpg";
import avatar7 from "../../../images/users/avatar-7.jpg";
import avatar8 from "../../../images/users/avatar-8.jpg";

// cmpany imgs
import cImg1 from "../../../images/companies/img-1.png";
import cImg2 from "../../../images/companies/img-2.png";
import cImg3 from "../../../images/companies/img-3.png";
import cImg4 from "../../../images/companies/img-4.png";
import cImg5 from "../../../images/companies/img-5.png";
import cImg7 from "../../../images/companies/img-7.png";

export default {
    data() {
        return {
            revenueChart: revenueChart,
            budgetChart: budgetChart,
            payoutsChart: payoutsChart,
            trafficSourceChart: trafficSourceChart,
            productModal: false,
            addAmount: false,
            pImg1,
            pImg2,
            pImg3,
            pImg4,
            pImg5,
            pImg6,
            avatar1,
            avatar2,
            avatar4,
            avatar5,
            avatar6,
            avatar7,
            avatar8,
            cImg1,
            cImg2,
            cImg3,
            cImg4,
            cImg5,
            cImg7,
        };
    },
    components: {
        Layout,
        SimpleBar,
        CountTo,
        SalesbyCountries,
        OrderVolume,
        OrderCalendar,
        OrderStatistics,
        PopularProducts,
        OrderStatuses,
    },
};
</script>

<template>
    <Layout>
        <b-row>
            <b-col sm="9">
                <OrderStatistics />
                <OrderVolume />
                <OrderCalendar />
            </b-col>
            <b-col sm="3">
                <OrderStatuses />
                <PopularProducts />
            </b-col>
        </b-row>
    </Layout>
</template>
