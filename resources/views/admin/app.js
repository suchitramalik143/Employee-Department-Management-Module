import {createApp} from "vue";
import SizeChart from "./js/SizeChart.vue";

const app = createApp({});
app.component('size-chart', SizeChart);

app.mount('#app');

