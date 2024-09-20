import {createApp} from "vue";
import NoDataComponent from "../common/js/component/NoDataComponent";


require('./../common/common')
require('../plugins/ratingSvg/jquery.star-rating-svg.min')
require('jquery.rateit/scripts/jquery.rateit.min')

// Register vue component
const app = createApp({});
app.component('no-result', NoDataComponent);

app.mount('#app');

