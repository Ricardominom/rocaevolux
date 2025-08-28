<script>
import axios from 'axios';
import { format } from 'date-fns';

export default {
    props: {
        warehouses: Array,
    },
    data() {
        return {
            search: '',
            selected: 0,
            loading: false,
            headers: [
                {
                    "title": "Warehouse",
                    "key": "name",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Description",
                    "key": "description",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "SQFT Available",
                    "key": "sqft_available",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "PC Available",
                    "key": "pc_available",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Caliber",
                    "key": "caliber",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Shade",
                    "key": "shade",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "SKU",
                    "key": "sku",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Series",
                    "key": "series",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Color",
                    "key": "color",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Size",
                    "key": "size",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Last Updated",
                    "key": "updated_at",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "SQFT Per Box",
                    "key": "sqft_per_box",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "PCS Per Box",
                    "key": "pcs_per_box",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "SQFT Per Pallet",
                    "key": "sqft_per_pallet",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Boxes Per Pallet",
                    "key": "boxes_per_pallet",
                    "align": "start",
                    "sortable": true
                },
                {
                    "title": "Weight Per Pallet",
                    "key": "weight_per_pallet",
                    "align": "start",
                    "sortable": true
                },
            ],
            items: []
        }
    },
    methods: {
        changeWarehouse(id) {

            // if (id === 0) {
            //     this.selected = this.selected.filter(num => num === id)
            //     this.selected.push(0)
            // }

            // if (this.selected.find(num => num === id)) {
            //     this.selected = this.selected.filter(num => num !== id && num !== 0)
            // } else {
            //     this.selected = this.selected.filter(num => num !== 0)
            //     this.selected.push(id)
            // }

            // if (this.selected.length === 0) {
            //     this.selected.push(0)
            // }

            this.selected = id;

            let formData = new FormData();
            formData.append("warehouses", this.selected);

            this.loading = true

            const that = this

            axios.post(`items-inventory`, formData)
                .then(function (resp) {
                    that.items = resp.data.items
                    that.loading = false
                }).catch(function (e) {
                    that.loading = false
                    console.log('FAILURE!!' + e)
                })
        },
        formattedDate(date) {
            return format(new Date(date), 'MM/dd/yyyy hh:mm a')
        },
        formatNumber(number) {
            return number.toLocaleString('en-US', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 2
            })
        }
    },
    mounted() {
        this.changeWarehouse(0);
    }
}
</script>
<template>

    <!-- <v-row class="d-flex justify-center mt-6">
        <v-col cols="11">
            <v-row class="d-flex flex-wrap justify-center">
                <v-col v-for="warehouse in warehouses" cols="auto m-5">
                    <h5>{{ warehouse.name }}</h5>
                    <p style="margin: 0px !important;">{{ warehouse.address }}</p>
                    <p style="margin: 0px !important;">{{ warehouse.city }} {{ warehouse.abbr_state }} {{
                        warehouse.zip_code
                        }}</p>
                    <p style="margin: 0px !important;">{{ warehouse.phone }}</p>
                </v-col>
            </v-row>
        </v-col>
    </v-row> -->

    <!-- <v-row class="d-flex justify-center mt-6">
        <v-col cols="11">
            <p style="font-weight: bold;">*** NEW JERSEY - EDISION, FULL PALLETS ONLY UNTIL FURTHER NOTICE ***</p>
        </v-col>
    </v-row> -->

    <v-row class="d-flex justify-center mt-6">
        <v-col cols="11">
            <v-row class="d-flex flex-wrap">
                <v-col cols="auto">
                    <v-btn size="small" variant="elevated"
                        :color="selected === 0 ? 'black' : 'white'"
                        @click="changeWarehouse(0)">ALL WHS</v-btn>
                </v-col>
                <v-col v-for="warehouse in warehouses" cols="auto">
                    <v-btn size="small" variant="elevated"
                        :color="selected === warehouse.id_warehouse ? 'black' : 'white'"
                        @click="changeWarehouse(warehouse.id_warehouse)">{{ warehouse.name }}</v-btn>
                </v-col>
            </v-row>
        </v-col>
    </v-row>

    <v-row class="d-flex justify-center mt-6">
        <v-col cols="3">
            <v-text-field v-model="search" label="Search by keyword" prepend-inner-icon="mdi-magnify" variant="outlined"
                hide-details single-line density="compact" class="w-100"></v-text-field>
        </v-col>
        <v-col cols="8"></v-col>
    </v-row>

    <v-row class="d-flex justify-center">
        <v-col cols="11" id="app">
            <v-data-table :headers="headers" :items="items" items-per-page="25"
                :page-text="`{0} to {1} of ${items.length}`" single-line density="compact" :search="search"
                select-strategy="single" fixed-header :loading="loading" class="elevation-1 striped-rows custom-header">
                <template v-slot:[`item.updated_at`]="{ item }">
                    {{ formattedDate(item.updated_at) }}
                </template>
                <template v-slot:[`item.sqft_available`]="{ item }">
                    {{ formatNumber(item.sqft_available) }}
                </template>
                <template v-slot:[`item.sqft_available`]="{ item }">
                    {{ formatNumber(item.sqft_available) }}
                </template>
                <template v-slot:[`item.pc_available`]="{ item }">
                    {{ formatNumber(item.pc_available) }}
                </template>
                <template v-slot:[`item.sqft_per_box`]="{ item }">
                    {{ formatNumber(item.sqft_per_box) }}
                </template>
                <template v-slot:[`item.pcs_per_box`]="{ item }">
                    {{ formatNumber(item.pcs_per_box) }}
                </template>
                <template v-slot:[`item.boxes_per_pallet`]="{ item }">
                    {{ formatNumber(item.boxes_per_pallet) }}
                </template>
                <template v-slot:[`item.weight_per_pallet`]="{ item }">
                    {{ formatNumber(item.weight_per_pallet) }}
                </template>
            </v-data-table>
        </v-col>
    </v-row>
</template>

<style>
.v-table.v-table--fixed-header>.v-table__wrapper>table>thead>tr>th {
    background-color: #DDE2E6 !important;
}

nav {
    position: relative !important;
}

tbody tr:nth-of-type(odd) {
    background-color: rgba(0, 0, 0, .05);
}
</style>