// app.js
import { createApp } from 'vue'
import { createVuetify } from 'vuetify'
import * as components from 'vuetify/components'
import * as directives from 'vuetify/directives'
import { createPinia } from 'pinia'
import 'vuetify/dist/vuetify.min.css'
import '@mdi/font/css/materialdesignicons.css' // Importa los iconos
import VueAxios from 'vue-axios'
import axios from 'axios'
import VueNestable from 'vue-nestable'

import tableComponent from './components/tableComponent.vue';


// Crea la instancia de Vuetify
const vuetify = createVuetify({
    components,
    directives,
});

const app = createApp({
});

const pinia = createPinia();

// Usa la instancia de Vuetify al crear la aplicación
app.use(vuetify)
app.use(pinia)
app.use(VueAxios, axios)
app.use(VueNestable)


// registrar componente
app.component("table-component", tableComponent);

app.mount('#app');