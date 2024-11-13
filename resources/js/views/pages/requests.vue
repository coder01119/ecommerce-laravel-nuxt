<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";

import api from "../../utils/api";

export default {
    data() {
        return {
            title: "Requests",
            items: [
                {
                    text: "Pages",
                    href: "/",
                },
                {
                    text: "Requests",
                    active: true,
                },
            ],
            requests: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                data: [],
            },
        };
    },
    async mounted() {
        await this.getRequests();
    },
    methods: {
        async getRequests() {
            this.isLoading = true;

            await api
                .get(
                    `/requests?limit=${this.requests.per_page}&page=${this.requests.current_page}`
                )
                .then(({ data }) => {
                    this.requests = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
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
        <b-row>
            <b-col lg="12">
                <b-card>
                    <b-card-body>
                        <table
                            class="table table-bquoteless table-centered align-middle table-nowrap mb-0"
                        >
                            <thead class="text-muted table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone number</th>
                                    <th>Message</th>
                                    <th>Created at</th>
                                </tr>
                            </thead>
                            <tbody class="list form-check-all">
                                <tr
                                    v-for="(data, index) of requests.data"
                                    :key="index"
                                >
                                    <td class="quote_id">
                                        {{ data.id }}
                                    </td>
                                    <td>
                                        {{ data.first_name }}
                                        {{ data.last_name }}
                                    </td>
                                    <td>
                                        {{ data.email }}
                                    </td>
                                    <td>
                                        {{ data.phone_number }}
                                    </td>
                                    <td>
                                        {{ data.message }}
                                    </td>
                                    <td>
                                        {{
                                            formatShortDateYMD(data.created_at)
                                        }}
                                        <br />
                                        {{ formatDateHMS(data.created_at) }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div
                            class="noresult"
                            v-if="!isLoading && requests?.data?.length < 1"
                        >
                            <div class="text-center py-4">
                                <i
                                    class="ph-magnifying-glass fs-1 text-primary"
                                ></i>
                                <h5 class="mt-2">Sorry! No Result Found</h5>
                            </div>
                        </div>
                        <div
                            class="d-flex justify-content-between w-full mt-2"
                            v-if="requests?.data?.length >= 1"
                        >
                            <div>
                                {{ requests?.from }} - {{ requests?.to }} /
                                {{ requests?.total }}
                            </div>
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="requests.current_page <= 1"
                                    @click="requests.current_page = 1"
                                >
                                    1
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="requests.current_page <= 1"
                                    @click="requests.current_page--"
                                >
                                    <i
                                        class="mdi mdi-chevron-left align-middle"
                                    ></i>
                                </b-link>
                                <ul class="pagination listjs-pagination mb-0">
                                    <li
                                        :class="{
                                            active:
                                                pageNumber ==
                                                requests.current_page,
                                            disabled: pageNumber == '...',
                                        }"
                                        v-for="(
                                            pageNumber, index
                                        ) in visiblePages"
                                        :key="index"
                                        @click="setCurrentPage(pageNumber)"
                                    >
                                        <b-link
                                            class="page"
                                            data-i="1"
                                            data-page="10"
                                        >
                                            {{ pageNumber }}
                                        </b-link>
                                    </li>
                                </ul>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="
                                        requests.current_page >=
                                        requests.last_page
                                    "
                                    @click="requests.current_page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="
                                        requests.current_page >=
                                        requests.last_page
                                    "
                                    @click="
                                        requests.current_page =
                                            requests.last_page
                                    "
                                >
                                    {{ requests.last_page }}
                                </b-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>
</template>
