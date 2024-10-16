import { defineConfig, loadEnv } from "vite";
import laravel from "laravel-vite-plugin";
import { viteStaticCopy } from "vite-plugin-static-copy";
import vue from "@vitejs/plugin-vue";

export default defineConfig((mode) => {
    const env = loadEnv(mode, process.cwd(), "");

    return {
        build: {
            manifest: true,
            rtl: true,
            outDir: "public/build/",
            cssCodeSplit: true,
            rollupOptions: {
                output: {
                    assetFileNames: (css) => {
                        if (css.name.split(".").pop() == "css") {
                            return "css/" + `[name]` + ".min." + "css";
                        } else if (
                            /png|jpe?g|svg|gif|tiff|bmp|ico/i.test(
                                css.name.split(".").pop()
                            )
                        ) {
                            return "images/" + css.name;
                        } else {
                            return "others/" + css.name;
                        }
                    },
                    entryFileNames: "js/" + `[name]` + `.js`,
                },
            },
        },
        plugins: [
            laravel({
                input: ["resources/scss/app.scss", "resources/js/app.js"],
                refresh: true,
            }),
            vue({
                template: {
                    transformAssetUrls: {
                        base: null,
                        includeAbsolute: false,
                    },
                },
            }),
            viteStaticCopy({
                targets: [
                    {
                        src: "resources/fonts",
                        dest: "",
                    },
                    {
                        src: "resources/images",
                        dest: "",
                    },
                ],
            }),
        ],
        define: {
            "process.env.MIX_APP_BEARER_TOKEN": JSON.stringify(
                env.MIX_APP_BEARER_TOKEN
            ),
        },
        resolve: {
            alias: {
                vue: "vue/dist/vue.esm-bundler.js",
            },
        },
    };
});
