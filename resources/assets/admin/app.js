import {createApp} from "vue";
import NoDataComponent from "../common/js/component/NoDataComponent.vue";
require('./../common/common')


const app = createApp({});
app.component('no-result', NoDataComponent);

app.mount('#app');
