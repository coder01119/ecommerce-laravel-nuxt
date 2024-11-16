<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { toast } from "vue3-toastify";

import api from "../../utils/api";
import DeleteModal from "./../../components/delete_modal.vue";

export default {
    data() {
        return {
            title: "Users",
            items: [
                {
                    text: "Ecommerce",
                    href: "/",
                },
                {
                    text: "Users",
                    active: true,
                },
            ],
            users: {
                current_page: 1,
                last_page: 1,
                per_page: 10,
                data: [],
            },

            event: {
                id: null,
                name: "",
                email: "",
                role: "manager",
                password: "",
            },
            deleteModal: false,
            userModal: false,
            dataEdit: false,
            isLoading: false,
            submitted: false,
        };
    },
    async mounted() {
        this.getUsers();
    },
    methods: {
        async getUsers() {
            this.isLoading = true;

            await api
                .get(
                    `/users?limit=${this.users.per_page}&page=${this.users.current_page}`
                )
                .then(({ data }) => {
                    this.users = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {
                    this.isLoading = false;
                });
        },
        setCurrentPage(pageNumber) {
            this.users.current_page = pageNumber;
        },
        async handleSubmit() {
            this.isLoading = true;
            this.submitted = true;

            if (this.dataEdit) {
                if (this.submitted && this.event.name && this.event.role) {
                    const user = {
                        name: this.event.name,
                        role: this.event.role,
                    };

                    if (this.event.password && this.event.password != "") {
                        user.password = this.event.password;
                    }

                    // Add customer data
                    api.put("/users/" + this.event.id, user)
                        .then(({ data }) => {
                            toast.success("Updated user successfully.");
                            this.getUsers();
                        })
                        .finally(() => {
                            this.isLoading = false;
                            this.userModal = false;
                        });
                }
            } else {
                this.submitted = true;
                if (
                    this.submitted &&
                    this.event.name &&
                    this.event.role &&
                    this.event.email &&
                    this.event.password
                ) {
                    const user = {
                        ...this.event,
                    };

                    // Add customer data
                    api.post("/users", user)
                        .then(({ data }) => {
                            toast.success("Created user successfully.");
                            this.getUsers();
                        })
                        .catch((error) => {
                            console.log("Error", error);
                        })
                        .finally(() => {
                            this.isLoading = false;
                            this.userModal = false;
                        });
                }
            }

            this.submitted = false;
        },
        addData() {
            this.event = {
                id: null,
                name: "",
                email: "",
                role: "manager",
                password: "",
            };

            this.dataEdit = false;
            this.userModal = true;
        },
        editData(data) {
            this.event = {
                id: data.id,
                name: data.name,
                email: data.email,
                role: data.role,
                password: "",
            };

            this.dataEdit = true;
            this.userModal = true;
        },
        showPass() {
            var passwordInput = document.querySelector("#password-field");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        },
        generatePass() {
            let charactersArray = "a-z,A-Z,0-9,#".split(",");
            let CharacterSet = "";
            let password = "";

            if (charactersArray.indexOf("a-z") >= 0) {
                CharacterSet += "abcdefghijklmnopqrstuvwxyz";
            }
            if (charactersArray.indexOf("A-Z") >= 0) {
                CharacterSet += "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
            }
            if (charactersArray.indexOf("0-9") >= 0) {
                CharacterSet += "0123456789";
            }
            if (charactersArray.indexOf("#") >= 0) {
                CharacterSet += "![]{}()%&*$#^<>~@|";
            }

            for (let i = 0; i < 24; i++) {
                password += CharacterSet.charAt(
                    Math.floor(Math.random() * CharacterSet.length)
                );
            }

            this.event.password = password;
        },
        deleteModalToggle(data) {
            this.event.id = data.id;
            this.deleteModal = true;
        },
        deleteData() {
            if (this.event.id) {
                // Add customer data
                api.delete(`/users/${this.event.id}`)
                    .then(async ({ data }) => {
                        toast.success(data.message);
                        this.getUsers();
                        this.deleteModal = false;
                    })
                    .catch(({ response: { data } }) => {
                        console.log("Error", data);
                        toast.error(data.message);
                    })
                    .finally(() => {
                        //
                    });
            }
        },
        setDeleteModal(value) {
            this.deleteModal = value;
        },
    },
    components: {
        Layout,
        PageHeader,
        DeleteModal,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />

        <b-row>
            <b-col lg="12">
                <b-card>
                    <b-card-header class="p-0">
                        <b-row>
                            <b-col
                                lg="12"
                                class="align-items-center justify-content-end gy-3 mt-0"
                            >
                                <div
                                    class="d-flex align-items-center justify-content-end gy-3"
                                >
                                    <b-button
                                        type="button"
                                        variant="primary"
                                        class="add-btn ms-auto"
                                        @click="addData"
                                    >
                                        <i
                                            class="bi bi-plus-circle align-baseline me-1"
                                        ></i>
                                        Add User
                                    </b-button>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-header>
                    <b-card-body class="p-0 pt-4">
                        <div class="table-responsive">
                            <table
                                class="table table-borderless table-centered align-middle table-nowrap mb-0"
                            >
                                <thead class="text-muted table-light">
                                    <tr>
                                        <!-- <th>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    value="option"
                                                    id="checkAll"
                                                    :checked="isSelectAll"
                                                    @click="selectAllOrders"
                                                />
                                                <label
                                                    class="form-check-label"
                                                    for="checkAll"
                                                ></label>
                                            </div>
                                        </th> -->
                                        <th scope="col" class="cursor-pointer">
                                            ID
                                        </th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Email</th>
                                        <th scope="col">Role</th>
                                        <th scope="col">Actie</th>
                                    </tr>
                                </thead>
                                <tbody class="list form-check-all">
                                    <tr
                                        v-for="(data, index) of this.users.data"
                                        :key="index"
                                    >
                                        <!-- <td>
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input"
                                                    type="checkbox"
                                                    name="chk_child"
                                                    :checked="
                                                        this.selectedOrders.some(
                                                            (order) =>
                                                                order.id ===
                                                                data.id
                                                        )
                                                    "
                                                    v-on:click="
                                                        selectOrder(data)
                                                    "
                                                />
                                                <label
                                                    class="form-check-label"
                                                ></label>
                                            </div>
                                        </td> -->
                                        <td>
                                            {{ data.id }}
                                        </td>
                                        <td>
                                            {{ data.name }}
                                        </td>
                                        <td>
                                            {{ data.email }}
                                        </td>
                                        <td>
                                            {{ data.role }}
                                        </td>
                                        <td>
                                            <ul
                                                class="d-flex gap-2 list-unstyled mb-0"
                                            >
                                                <li>
                                                    <b-button
                                                        size="sm"
                                                        variant="subtle-primary"
                                                        class="btn-icon"
                                                        @click="editData(data)"
                                                    >
                                                        <i
                                                            class="ri-pencil-fill"
                                                        ></i>
                                                    </b-button>
                                                </li>

                                                <li>
                                                    <b-link
                                                        href="javascript: void(0);"
                                                        class="btn btn-subtle-danger btn-icon btn-sm remove-item-btn"
                                                        @click="
                                                            deleteModalToggle(
                                                                data
                                                            )
                                                        "
                                                    >
                                                        <i class="ph-trash"></i
                                                    ></b-link>
                                                </li>
                                            </ul>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <div
                                class="noresult"
                                v-if="!isLoading && users.data.length < 1"
                            >
                                <div class="text-center py-4">
                                    <i
                                        class="ph-magnifying-glass fs-1 text-primary"
                                    ></i>
                                    <h5 class="mt-2">Sorry! No Result Found</h5>
                                    <p class="text-muted mb-0">
                                        We've searched more than 150+ users We
                                        did not find any users for you search.
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div
                            class="d-flex justify-content-between w-full mt-2"
                            v-if="users.data.length >= 1"
                        >
                            <div>
                                {{ users?.from }} - {{ users?.to }} /
                                {{ users?.total }}
                            </div>
                            <div class="pagination-wrap hstack gap-2">
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="users.current_page <= 1"
                                    @click="users.current_page = 1"
                                >
                                    1
                                </b-link>
                                <b-link
                                    class="page-item pagination-prev"
                                    href="#"
                                    :disabled="users.current_page <= 1"
                                    @click="users.current_page--"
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
                                                users.current_page,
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
                                        users.current_page >= users.last_page
                                    "
                                    @click="users.current_page++"
                                >
                                    <i
                                        class="mdi mdi-chevron-right align-middle"
                                    ></i>
                                </b-link>
                                <b-link
                                    class="page-item pagination-next"
                                    href="#"
                                    :disabled="
                                        users.current_page >= users.last_page
                                    "
                                    @click="
                                        users.current_page = users.last_page
                                    "
                                >
                                    {{ users.last_page }}
                                </b-link>
                            </div>
                        </div>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>
    </Layout>

    <LoadingIndicator :isLoading="isLoading" />

    <b-modal
        class="fade"
        v-model="userModal"
        hide-footer
        header-class="bg-light p-3"
        :title="dataEdit ? 'Edit User' : 'Add User'"
        id="userModal"
        centered
    >
        <b-form
            class="tablelist-form"
            autocomplete="off"
            novalidate
            @submit.prevent="handleSubmit"
        >
            <div class="mb-3">
                <label for="slug-field" class="form-label">Name *</label>
                <input
                    type="text"
                    id="slug-field"
                    class="form-control"
                    placeholder="Enter name"
                    v-model="event.name"
                    :class="{
                        'is-invalid': submitted && !event.name,
                    }"
                />
            </div>
            <div class="mb-3">
                <label for="slug-field" class="form-label">Email *</label>
                <input
                    type="email"
                    id="email-field"
                    class="form-control"
                    placeholder="Enter email"
                    v-model="event.email"
                    :class="{
                        'is-invalid': submitted && !event.email,
                    }"
                    :disabled="dataEdit"
                />
            </div>
            <div class="mb-3">
                <label for="order-website-url-field" class="form-label">
                    {{ dataEdit ? "New password" : "Password *" }}
                </label>
                <div class="d-flex w-100%">
                    <div
                        class="position-relative auth-pass-inputgroup flex-grow-1"
                    >
                        <input
                            type="password"
                            id="password-field"
                            class="form-control"
                            placeholder="Enter password"
                            v-model="event.password"
                            :class="{
                                'is-invalid':
                                    submitted && !event.password && !dataEdit,
                            }"
                        />
                        <b-button
                            variant="link"
                            class="position-absolute end-0 top-0 text-decoration-none text-muted password-addon"
                            type="button"
                            @click="showPass"
                            id="password-addon"
                            ><i class="ri-eye-fill align-middle"></i
                        ></b-button>
                    </div>
                    <b-button
                        variant="primary"
                        type="button"
                        @click="generatePass"
                        >Generate</b-button
                    >
                </div>
            </div>
            <div class="mb-3">
                <label for="parent-id-field" class="form-label"> Role </label>

                <b-form-select
                    class="form-select"
                    aria-label=".form-select-sm example"
                    v-model="event.role"
                >
                    <option :value="null"></option>
                    <option value="admin">Admin</option>
                    <option value="manager">Manager</option>
                </b-form-select>
            </div>
            <div>
                <div class="hstack gap-2 justify-content-end">
                    <b-button
                        type="button"
                        variant="light"
                        @click="userModal = false"
                    >
                        Close
                    </b-button>
                    <b-button type="submit" variant="success" id="add-btn">
                        {{ dataEdit ? "Update" : "Add User" }}
                    </b-button>
                </div>
            </div>
        </b-form>
    </b-modal>

    <DeleteModal
        :delete-data="deleteData"
        :delete-modal="deleteModal"
        :set-delete-modal="setDeleteModal"
    />
</template>
