<template>
    <div class="chart-container">
        <div class="mb-3">
            <label class="form-label">Name <em class="text-danger">*</em></label>
            <input type="text" name="name" class="form-control" placeholder="Enter Name here" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Internal diameter <em class="text-danger">*</em></label>
            <input type="text" autocomplete="off" name="internal_dia" class=""
                placeholder="Enter values separated by commas" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Circumference <em class="text-danger">*</em></label>
            <input type="text" autocomplete="off" name="circumference" class=""
                placeholder="Enter values separated by commas" required>
        </div>

        <div class="justify-content-end d-flex">
            <button type="submit" class="btn btn-blue">Create</button>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from "vue";

const props = defineProps({
    packages: {
        type: Array,
        required: true
    },
    categories: {
        type: Array,
        default: () => [],
    },
    detail: {
        type: Object,
        default: {}
    },
    selectedProducts: {
        type: Array,
        default: () => []
    }
});


const toggleStep = (step) => {
    currentStep.value = step;
};

const titleError = computed(() => {
    return !giftHamperTitle.value.trim();
});

const image = ref('');
const fileInput = ref(null);

function isBase64(str) {
    return str.startsWith('data:image/');
}

function selectImage() {
    fileInput.value.click();
}

function onFileChange(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (e) => {
            image.value = e.target.result;
        };
        reader.readAsDataURL(file);
    }
}

onMounted(() => {
    const detail = props.detail;

    if (detail && detail.id) {
        giftHamperTitle.value = detail.title;
        image.value = detail.image;
        packagingBox.value = props.packages.find(box => box.id === detail.package_id);

        selectedProducts.value = detail.details.map(item => ({
            name: item.product_name,
            id: item.product_id,
            price: item.price,
            image: item.image || null,
            selectedOptions: JSON.parse(item.options),
            quantity: item.quantity || 1
        }));
    }
});

const startPage = computed(() => {
    if (totalPages.value <= 5) return 1;
    if (currentPage.value <= 3) return 1;
    if (currentPage.value >= totalPages.value - 2)
        return Math.max(totalPages.value - 4, 1);
    return currentPage.value - 2;
});

const endPage = computed(() => {
    if (totalPages.value <= 5) return totalPages.value;
    if (currentPage.value <= 3) return Math.min(5, totalPages.value);
    if (currentPage.value >= totalPages.value - 2) return totalPages.value;
    return currentPage.value + 2;
});

const pageNumbers = computed(() => {
    const pages = [];
    for (let i = startPage.value; i <= endPage.value; i++) {
        pages.push(i);
    }
    return pages;
});

const goToPage = (page) => {
    if (page > 0 && page <= totalPages.value) {
        fetchProducts(page);
    }
};

const activeCategory = ref(props.categories[0]);
const selectedCategory = ref(null);
const selectedCategoryName = ref("Select Categories");

function handleCategorySelect(e, category) {
    e.preventDefault();
    activeCategory.value = category;
    selectedCategory.value = category.id;
    selectedCategoryName.value = category.title;
    filterProduct();
}


function changeStep(step) {
    if (step === "products" && !packagingBox.value) {
        toastr["error"]("Please select a gift box.");
        return;
    }
    if (step === "brand" && selectedProducts.value.length === 0) {
        toastr["error"]("Please select at least one product.");
        return;
    }
    currentStep.value = step;
}

const selectedProducts = ref([...props.selectedProducts]);

function addProduct(product, price, options) {
    const updatedList = selectedProducts.value.slice();
    updatedList.push({
        ...product,
        selectedOptions: options,
        quantity: 1,
        price: price
    });
    selectedProducts.value = updatedList;
}

function removeProduct(product) {
    const updatedList = selectedProducts.value.filter(p => p.id !== product.id);
    selectedProducts.value = updatedList;
}

function selectPackagingBox(box) {
    packagingBox.value = box;
}

function filterProduct() {
    fetchProducts(1);
}

const fetchProducts = (page = 1) => {
    isLoading.value = true;
    error.value = null;

    $.ajax({
        url: "/search-product",
        type: "GET",
        data: {
            page,
            search_term: search_term.value,
            category_id: selectedCategory.value,
            search_type: "gift_hamper",
        },
        success: function (response) {
            if (response.success) {
                products.value = response.data.map((product) => {
                    product.selected = props.selectedProducts.includes(product.id);
                    return product;
                });
                totalPages.value = response.pages;
                currentPage.value = page;
            } else {
                error.value = "Error fetching products. Please try again.";
            }
        },
        error: function (jqXHR, textStatus, errorThrown) {
            error.value = "Error fetching products. Please try again.";
            console.error("AJAX Error:", textStatus, errorThrown);
        },
        complete: function () {
            isLoading.value = false;
        },
    });
};

function handleParentClick(category) {
    if (category.all_child && category.all_child.length) {
        activeCategory.value = category;
    } else {
        selectCategory(category.id, category.title);
    }
}

function selectCategory(categoryId, categoryName) {
    selectedCategory.value = categoryId;
    selectedCategoryName.value = categoryName;
    filterProduct();
}

onMounted(() => {
    fetchProducts();
});

const quantity = computed(() => props.detail.quantity || 0);
</script>


<style scoped>
.parent {
    position: relative;
}

.list-group-item.bg-danger {
    background-color: #dc3545 !important;
    color: white;
}

.card {
    border: 1px solid #ddd;
    max-width: 600px !important;
    border-radius: 0.5rem;
    overflow: hidden;
}

.list-group-item {
    cursor: pointer;
}

.dropdown-menu.card {
    min-width: 30rem !important;
}

.dropdown-menu .list-group .dropdown-item:hover {
    background-color: #dc3545;
    /* bg-danger color */
    color: #fff;
    /* text-white color */
}

.spinner {
    display: flex;
    justify-content: center;
    align-items: center;
}

.spinner i {
    font-size: 18px;
    color: white;
}

.menu-column-wrapper {
    background-color: #fff;
    display: flex;

    .menu-column {

        h3 {
            font-size: 16px;
            margin-bottom: 10px;
            color: var(--tblr-primary);
        }

        ul {
            list-style-type: none;
            padding: 0;

            li {
                margin-bottom: 8px;
                font-size: 14px;

                a {
                    text-decoration: none;
                    /* color: #000; */
                    color: var(--body-text-primary);
                    line-height: 22px;
                    font-size: 14px;
                    font-weight: 400;

                    &:hover {
                        color: var(--tblr-primary);
                    }
                }
            }
        }
    }

    .main-category {
        min-width: 240px;
        padding: 12px 6px;
        padding-right: 0px;
        border-right: 1px solid var(--gray-50);
    }

    .secondary-category {
        position: relative;
        padding: 12px 16px;
        min-width: 240px;
        overflow: hidden;
    }

    .third-category-level {
        background: white;
        position: absolute;
        top: 0px;
        width: 100%;
        padding: 14px 0px;
        left: 100%;
        transition: all 0.3s;
        height: 100%;

        li {
            padding-left: 10px;
            margin-bottom: 5px;
        }

        .third-level-header {
            padding: 10px 10px;
            cursor: pointer;
            /* border-bottom: 1px solid var(--gray-50); */
        }
    }

    .show-third-level {
        .third-category-level {
            left: 0;
            transition: all 0.3s;
        }
    }

    li {
        a {
            padding: 8px 10px;
            display: flex;
            margin-bottom: 4px;
            text-decoration: none;
            color: var(--text-body);
            justify-content: space-between;
            align-items: center;

            &.active,
            &:hover,
            &:focus {
                background: var(--tblr-primary);
                color: white;
            }
        }
    }


}

.image-preview {
    position: relative;
    width: 100%;
    height: 100%;
}

.image-preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.edit-icon {
    position: absolute;
    top: 1px;
    right: 1px;
    color: white;
    font-size: 10px;
    cursor: pointer;
    background: rgb(176 134 134 / 58%);
    border-radius: 50%;
    padding: 4px;
}

.upload-box {
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
}

.avatar.avatar-xl {
    border: none !important;

}

.gift-hamper .gift-overview-card.product-card {
    max-height: 990px !important;
}
</style>
