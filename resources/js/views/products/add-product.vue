<script>
import Layout from "../../layouts/main.vue";
import PageHeader from "../../components/page-header.vue";
import { ref, watch } from "vue";
import useVuelidate from "@vuelidate/core";
import Multiselect from "@vueform/multiselect";

// Editors
import { reactive } from "vue";
import CKEditor from "@ckeditor/ckeditor5-vue";
import ClassicEditor from "@ckeditor/ckeditor5-build-classic";

import DropZone from "@/common/dropZone.vue";
import docImg from "../../../images/new-document.png";
import axios from "axios";

export default {
    data() {
        return {
            title: "Add Product",
            items: [
                {
                    text: "Add Product",
                    active: true,
                },
            ],
            docImg,
            categories: [],
            selectedCategories: [],
            categoryOptions: [
                { value: "", label: "Select categories" },
                { value: "Appliances", label: "Appliances" },
                {
                    value: "Automotive Accessories",
                    label: "Automotive Accessories",
                },
                { value: "Electronics", label: "Electronics" },
                { value: "Fashion", label: "Fashion" },
                { value: "Furniture", label: "Furniture" },
                { value: "Footwear", label: "Footwear" },
                { value: "Sportswear", label: "Sportswear" },
                { value: "Watches", label: "Watches" },
                { value: "Headphones", label: "Headphones" },
                { value: "Other Accessories", label: "Other Accessories" },
            ],
            selectedType: "",
            typeOptions: [
                { value: "", label: "Select Type" },
                { value: "Simple", label: "Simple" },
                { value: "Classified", label: "Classified" },
            ],
            tags: ["Fashion", "Style", "Brands", "Puma"],
            tagOption: ["Fashion", "Style", "Brands", "Puma"],
            selectedStatus: "",
            statusOptions: [
                { value: "Published", label: "Published" },
                { value: "Scheduled", label: "Scheduled" },
                { value: "Draft", label: "Draft" },
            ],
            selectedVisibility: "",
            visibilityOptions: [
                { value: "Public", label: "Public" },
                { value: "Hidden", label: "Hidden" },
            ],
            selectedUnit: "",
            unitOptions: [
                { value: "", label: "Select Unit" },
                { value: "Kilogram", label: "Kilogram" },
                { value: "Pieces", label: "Pieces" },
            ],
            editor: ClassicEditor,
            editorData: "",
            content: "<h1>Some initial content</h1>",
            plugins: [
                "advlist autolink link image lists charmap print preview hr anchor pagebreak spellchecker",
                "searchreplace wordcount visualblocks visualchars code fullscreen insertdatetime media nonbreaking",
                "save table contextmenu directionality emoticons template paste textcolor",
            ],
            toolbar:
                "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | print preview media fullpage | forecolor backcolor emoticons",
            options: {
                height: 300,
                style_formats: [
                    { title: "Bold text", inline: "b" },
                    {
                        title: "Red text",
                        inline: "span",
                        styles: { color: "#ff0000" },
                    },
                    {
                        title: "Red header",
                        block: "h1",
                        styles: { color: "#ff0000" },
                    },
                    { title: "Example 1", inline: "span", classes: "example1" },
                    { title: "Example 2", inline: "span", classes: "example2" },
                    { title: "Table styles" },
                    {
                        title: "Table row 1",
                        selector: "tr",
                        classes: "tablerow1",
                    },
                ],
            },
        };
    },
    async mounted() {
        this.getCategories();
    },
    setup() {
        // product dropzone
        let files = ref([]);
        let dropzoneFile = ref("");
        const drop = (e) => {
            dropzoneFile.value = e.dataTransfer.files[0];
            files.value.push(dropzoneFile.value);
        };
        const selectedFile = () => {
            dropzoneFile.value =
                document.querySelector(".dropzoneFile").files[0];
            files.value.push(dropzoneFile.value);
        };
        watch(
            () => [...files.value],
            () => [...galleryFiles.value],
            (currentValue) => {
                return currentValue;
            }
        );

        // gallery dropzone
        let galleryFiles = ref([]);
        let galleryDropzoneFile = ref("");
        const galleryDrop = (e) => {
            galleryDropzoneFile.value = e.dataTransfer.files[0];
            galleryFiles.value.push(galleryDropzoneFile.value);
        };
        const gallerySelectedFile = () => {
            galleryDropzoneFile.value = document.querySelector(
                ".galleryDropzoneFile"
            ).files[0];
            galleryFiles.value.push(galleryDropzoneFile.value);
        };
        //

        const state = reactive({
            content:
                "<h3><span class='ql-size-large;'>Hello World!</span></h3><p><br></p><h3>This is an simple editable area.</h3><p><br></p><ul><li>Select a text to reveal the toolbar.</li><li>Edit rich document on-the-fly, so elastic!</li></ul><p><br></p><p>End of simple area</p>",
            _content: "",
            disabled: false,
        });

        return {
            dropzoneFile,
            files,
            drop,
            selectedFile,
            galleryDropzoneFile,
            galleryFiles,
            galleryDrop,
            gallerySelectedFile,
            v$: useVuelidate(),
            state,
        };
    },
    computed: {
        sortedCategories() {
            const sorted = [];
            // First, get all the top-level categories (parent_id is null)
            const topLevelCategories = this.categories.filter(
                (category) => category.parent_id === null
            );
            console.log("topLevelCategories", topLevelCategories);
            // Loop through each top-level category
            topLevelCategories.forEach((topLevelCategory) => {
                // Add the top-level category to the sorted array
                sorted.push(topLevelCategory);
                console.log("topLevelCategory", topLevelCategory);
                // Find all the sub-categories of the current top-level category
                const subCategories = this.categories.filter(
                    (category) => category.parent_id === topLevelCategory.id
                );
                // Sort the sub-categories by name
                subCategories.sort((a, b) => a.name.localeCompare(b.name));
                console.log("subCategories", subCategories);
                // Add the sub-categories to the sorted array
                sorted.push(...subCategories);
            });
            return sorted;
        },
    },
    methods: {
        deleteRecord(ele) {
            ele.target.parentElement.parentElement.parentElement.remove();
        },
        async getCategories() {
            await axios
                .get("/api/categories")
                .then(({ data }) => {
                    this.categories = data;
                })
                .catch(({ response: { data } }) => {})
                .finally(() => {});
        },
    },
    components: {
        Layout,
        PageHeader,
        DropZone,
        ckeditor: CKEditor.component,
        Multiselect,
    },
};
</script>

<template>
    <Layout>
        <PageHeader :title="title" :items="items" />
        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col xxl="4">
                                <b-card-title
                                    title-tag
                                    class="b-card-title mb-3"
                                    >Product Information</b-card-title
                                >
                                <p class="text-muted">
                                    Product Information refers to any
                                    information held by an organisation about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <form action="#!">
                                    <div class="mb-3">
                                        <label
                                            for="productName"
                                            class="form-label"
                                            >Product Name
                                            <span class="text-danger"> * </span>
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control"
                                            id="productName"
                                            placeholder="Enter product name"
                                            required
                                        />
                                    </div>
                                    <div class="mb-3">
                                        <label
                                            for="productCategories"
                                            class="form-label"
                                            >Categories
                                            <span class="text-danger"
                                                >*</span
                                            ></label
                                        >

                                        <b-form-select
                                            v-model="selectedSm"
                                            class="form-select"
                                            aria-label=".form-select-sm example"
                                        >
                                            <option
                                                v-for="category of sortedCategories"
                                                :key="category.id"
                                                :value="category.slug"
                                                :disabled="
                                                    category.parent_id == null
                                                "
                                            >
                                                {{
                                                    category.parent_id !=
                                                        null && " &nbsp;&nbsp; "
                                                }}
                                                {{ category.name }}
                                            </option>
                                        </b-form-select>
                                    </div>
                                    <b-row>
                                        <b-col lg="6">
                                            <div class="mb-3">
                                                <label
                                                    for="productStocks"
                                                    class="form-label"
                                                >
                                                    Stocks
                                                    <span class="text-danger">
                                                        *
                                                    </span>
                                                </label>
                                                <input
                                                    type="number"
                                                    class="form-control"
                                                    id="productStocks"
                                                    placeholder="Enter stocks"
                                                    required
                                                />
                                            </div>
                                        </b-col>
                                        <b-col lg="6">
                                            <div class="mb-3">
                                                <label
                                                    for="productPrice"
                                                    class="form-label"
                                                    >Price
                                                    <span class="text-danger"
                                                        >*</span
                                                    ></label
                                                >
                                                <input
                                                    type="text"
                                                    class="form-control"
                                                    id="productPrice"
                                                    placeholder="Enter price"
                                                    required
                                                />
                                            </div>
                                        </b-col>
                                    </b-row>
                                </form>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col xxl="4">
                                <b-card-title
                                    title-tag
                                    class="b-card-title mb-3"
                                    >Description</b-card-title
                                >
                                <p class="text-muted">
                                    Product Information refers to any
                                    information held by an organization about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <div>
                                    <label class="form-label"
                                        >Product Description
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <div class="ckeditor-classic">
                                        <ckeditor
                                            v-model="editorData"
                                            :editor="editor"
                                        ></ckeditor>
                                    </div>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <b-row>
            <b-col lg="12">
                <b-card no-body>
                    <b-card-body>
                        <b-row>
                            <b-col xxl="4">
                                <b-card-title
                                    title-tag
                                    class="b-card-title mb-3"
                                    >Images</b-card-title
                                >
                                <p class="text-muted">
                                    Product Information refers to any
                                    information held by an organization about
                                    the products it produces, buys, sells or
                                    distributes.
                                </p>
                            </b-col>
                            <b-col xxl="8">
                                <div class="mb-4">
                                    <label class="form-label"
                                        >Product Images
                                        <span class="text-danger"
                                            >*</span
                                        ></label
                                    >
                                    <DropZone
                                        @drop.prevent="drop"
                                        @change="selectedFile"
                                        files="product images"
                                        cloudIcon="remix"
                                        :isMultiple="false"
                                    />

                                    <ul
                                        class="list-unstyled mb-0"
                                        id="dropzone-preview"
                                    >
                                        <li
                                            class="mt-2"
                                            id="dropzone-preview-list"
                                        >
                                            <div
                                                class="border rounded"
                                                v-for="(file, index) of files"
                                                :key="index"
                                            >
                                                <div class="d-flex p-2">
                                                    <div
                                                        class="flex-shrink-0 me-3"
                                                    >
                                                        <div
                                                            class="avatar-sm bg-light rounded"
                                                        >
                                                            <img
                                                                class="img-fluid rounded d-block"
                                                                :src="docImg"
                                                                alt="Dropzone-Image"
                                                            />
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="pt-1">
                                                            <h5
                                                                class="fs-md mb-1"
                                                            >
                                                                &nbsp;
                                                                {{ file.name }}
                                                            </h5>
                                                            <p
                                                                class="fs-sm text-muted mb-0"
                                                            >
                                                                <strong>{{
                                                                    file.size /
                                                                    1024
                                                                }}</strong>
                                                                KB
                                                            </p>
                                                            <strong
                                                                class="error text-danger"
                                                            ></strong>
                                                        </div>
                                                    </div>
                                                    <div
                                                        class="flex-shrink-0 ms-3"
                                                    >
                                                        <b-button
                                                            variant="danger"
                                                            class="sm"
                                                            @click="
                                                                deleteRecord
                                                            "
                                                            >Delete</b-button
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </b-col>
                        </b-row>
                    </b-card-body>
                </b-card>
            </b-col>
        </b-row>

        <div class="hstack gap-2 justify-content-end mb-3">
            <b-button variant="danger"
                ><i class="ph-x align-middle"></i> Cancel</b-button
            >
            <b-button variant="primary">Submit</b-button>
        </div>
    </Layout>
</template>
