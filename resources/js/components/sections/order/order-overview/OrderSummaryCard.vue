<script>
export default {
    props: {
        order: {
            type: Object,
            required: true,
        },
    },
};
</script>

<template>
    <b-card no-body>
        <b-card-header>
            <b-card-title title-tag="h6" class="mb-0">
                Total order amount
            </b-card-title>
        </b-card-header>
        <b-card-body class="pt-4">
            <div class="table-responsive table-card mb-0">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <td>Subtotaal:</td>
                            <td class="text-end">
                                {{ formatPriceToEUR(order?.subtotal / 1.21) }}
                            </td>
                        </tr>
                        <tr>
                            <td>BTW:</td>
                            <td class="text-end">
                                {{
                                    formatPriceToEUR(
                                        (order?.subtotal * 0.21) / 1.21
                                    )
                                }}
                            </td>
                        </tr>
                        <tr>
                            <td>Discount:</td>
                            <td class="text-end">
                                {{
                                    formatPriceToEUR(
                                        order?.total - order?.subtotal
                                    )
                                }}
                            </td>
                        </tr>
                        <tr class="border-top border-top-dashed">
                            <th scope="row">Totaal:</th>
                            <th class="text-end">
                                {{ formatPriceToEUR(order?.total) }}
                            </th>
                        </tr>
                        <tr>
                            <td>Borg:</td>
                            <td class="text-end">
                                {{ formatPriceToEUR(0) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </b-card-body>
    </b-card>
</template>
