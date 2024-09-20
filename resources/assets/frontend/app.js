import {createApp} from "vue";
import NoDataComponent from "../common/js/component/NoDataComponent";
import ProductCard from "./js/ProductCard.vue";
import AddressBook from "./js/AddressBook.vue";
import HeaderCategoryList from "./js/components/HeaderCategoryList.vue";
import ProductDetail from "./js/ProductDetail.vue";
import CartProduct from "./js/components/CartProduct.vue";
import LoginForm from "./js/LoginForm.vue";
import ListingPageFilter from "./js/ListingPageFilter.vue";


require('./../common/common')
require('../plugins/ratingSvg/jquery.star-rating-svg.min')
require('jquery.rateit/scripts/jquery.rateit.min')

// Register vue component
const app = createApp({});
app.component('no-result', NoDataComponent);
app.component('product-card', ProductCard);
app.component('address-list', AddressBook);
app.component('header-category-list', HeaderCategoryList);
// app.component('catalog-product', CatalogProduct);
app.component('product-detail', ProductDetail);
// app.component('cart-product', CartProduct);

app.component('login-form',LoginForm);
app.component('listing-page-filter',ListingPageFilter);

app.mount('#app');
require('./js/header')
require('./js/custom')

