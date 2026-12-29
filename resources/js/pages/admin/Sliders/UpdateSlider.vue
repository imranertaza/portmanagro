<template>
    <DashboardHeader title="Update Slider / Ad" />
    <section class="content">
        <div class="container-fluid">
            <div class="row row-cols-1">
                <div class="card card-purple">
                    <div class="card-header">
                        <h3 class="card-title">Edit Slider / Ad</h3>
                    </div>

                    <form @submit.prevent="updateSlide">
                        <div class="card-body">
                            <div class="row">
                                <!-- Left Column -->
                                <div class="col-md-8">
                                    <!-- Placement Key Multiselect -->
                                    <div class="form-group">
                                        <label>Placement / Section (Multi-Select) <span class="text-danger">*</span></label>
                                        <Multiselect v-model="form.keys" mode="tags" :options="placementOptions"
                                            :close-on-select="false" :searchable="true" :create-option="true"
                                            placeholder="Select one or more placements / sections"
                                            class="multiselect-custom" />
                                        <small class="text-muted">Choose where this slide/ad appears across the
                                            storefront.</small>
                                    </div>

                                    <!-- Subtitle / Badge -->
                                    <div class="form-group">
                                        <label>Badge / Tagline</label>
                                        <input v-model="form.subtitle" type="text" class="form-control"
                                            placeholder="e.g. Featured Solution, New Arrival, Commercial" />
                                    </div>

                                    <!-- Title -->
                                    <div class="form-group">
                                        <label>Slide Title <span class="text-danger">*</span></label>
                                        <input v-model="form.title" type="text" class="form-control"
                                            placeholder="e.g. The Future of Pure Living" required />
                                    </div>

                                    <!-- Description -->
                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea v-model="form.description" class="form-control" rows="4"
                                            placeholder="Write slide description here..."></textarea>
                                    </div>

                                    <!-- Button Text -->
                                    <div class="form-group">
                                        <label>Button CTA Text</label>
                                        <input v-model="form.button_text" type="text" class="form-control"
                                            placeholder="e.g. VIEW PRODUCTS, LEARN MORE, GET A QUOTE" />
                                    </div>

                                    <!-- Link -->
                                    <div class="form-group">
                                        <label>Target URL / Route Link</label>
                                        <input v-model="form.link" type="text" class="form-control"
                                            placeholder="e.g. /products, /category/solutions, https://..." />
                                    </div>

                                    <!-- Order -->
                                    <div class="form-group">
                                        <label>Order</label>
                                        <input v-model="form.order" type="number" class="form-control" min="1" />
                                    </div>

                                    <!-- Status -->
                                    <div class="form-group">
                                        <label>Status <span class="text-danger">*</span></label>
                                        <select v-model="form.enabled" class="custom-select" required
                                            :class="form.enabled == 1 ? 'bg-success text-white' : 'bg-transparent text-dark'">
                                            <option :value="1">Active</option>
                                            <option :value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <!-- Right Column -->
                                <div class="col-md-4">
                                    <!-- File Upload -->
                                    <div class="form-group">
                                        <label>Upload Slide Image <span class="text-danger">*</span></label>
                                        <Vue3Dropzone v-model="fileUpload" v-model:previews="previews" mode="edit"
                                            :allowSelectOnPreview="true" :maxFiles="1" />
                                        
                                        <div class="mt-2 p-2 bg-light border rounded small">
                                            <div class="font-weight-bold text-dark mb-1">
                                                <i class="fas fa-info-circle text-primary mr-1"></i> Recommended Dimensions by Placement:
                                            </div>
                                            <div :class="form.keys?.includes('banner_section') ? 'text-primary font-weight-bold' : 'text-muted'" class="mb-1">
                                                • <strong>Homepage Hero Slider:</strong> 1400 × 520px or 1920 × 600px (Wide panoramic banner)
                                            </div>
                                            <div :class="form.keys?.some(k => k !== 'banner_section') ? 'text-dark' : 'text-muted'">
                                                • <strong>Sidebar & Card Ads:</strong> 600 × 400px or 400 × 260px (Landscape ~4:3)
                                            </div>
                                        </div>

                                        <div v-if="previews && previews.length && previews[0]" class="mt-2 text-center">
                                            <img :src="previews[0]" alt="Preview" class="img-thumbnail"
                                                style="max-height: 120px;" />
                                        </div>
                                    </div>

                                    <!-- Mobile Slider Image Upload -->
                                    <div class="form-group">
                                        <label>Mobile Slider Image <span class="text-muted font-weight-normal">(Optional)</span></label>
                                        <Vue3Dropzone :key="mobileDropzoneKey" v-model="mobileFileUpload"
                                            v-model:previews="mobilePreviews" mode="edit"
                                            :allowSelectOnPreview="true" :maxFiles="1" />

                                        <div class="mt-2 p-2 bg-light border rounded small text-muted">
                                            <i class="fas fa-mobile-alt text-primary mr-1"></i>
                                            Optional image shown on mobile screens (<code>&le; 767px</code>).
                                            Recommended: 768 × 400px. Falls back to the desktop image if not uploaded.
                                        </div>

                                        <div v-if="mobilePreviews && mobilePreviews.length && mobilePreviews[0]" class="mt-2 text-center">
                                            <img :src="mobilePreviews[0]" alt="Mobile Slider Preview" class="img-thumbnail"
                                                style="max-height: 120px;" />
                                            <div class="mt-2">
                                                <button type="button" class="btn btn-sm btn-outline-danger"
                                                    @click="removeMobileImage">
                                                    <i class="fas fa-trash-alt mr-1"></i> Remove Mobile Image
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <button type="submit" class="btn btn-success btn-block">
                                            Update
                                        </button>
                                        <RouterLink :to="{ name: 'Sliders' }" class="btn btn-secondary btn-block mt-2">
                                            Cancel
                                        </RouterLink>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import DashboardHeader from "@/components/DashboardHeader.vue";
import Vue3Dropzone from "@jaxtheprime/vue3-dropzone";
import "@jaxtheprime/vue3-dropzone/dist/style.css";
import Multiselect from '@vueform/multiselect';
import '@vueform/multiselect/themes/default.css';
import axios from "axios";
import { onMounted, reactive, ref, watch } from "vue";
import { useToast } from "@/composables/useToast";
import { useRoute, useRouter } from "vue-router";
import { getImageUrl } from "../../../layouts/helpers/helpers";

const toast = useToast();
const route = useRoute();
const router = useRouter();
const fileUpload = ref(null);
const previews = ref([]);
const mobileFileUpload = ref(null);
const mobilePreviews = ref([]);
const mobileDropzoneKey = ref(0);
const hadInitialMobileImage = ref(false);
const removeMobileImageFlag = ref(false);

watch(mobileFileUpload, (files) => {
    if (files && files.length > 0 && files[0]?.file) {
        removeMobileImageFlag.value = false;
    }
});

const placementOptions = [
    { value: 'banner_section', label: 'Homepage Hero Slider' },
    { value: 'category_sidebar', label: 'Category Sidebar Ads' },
    { value: 'featured_ad', label: 'Featured Ad Card' },
    { value: 'about_us', label: 'About Us Ads' },
    { value: 'products', label: 'Products Ads' },
    { value: 'filter', label: 'Filter Products Ads' },
    { value: 'compare', label: 'Compare Page Ads' },
    { value: 'favorite', label: 'Wishlist / Favorite Page Ads' },
];

const form = reactive({
    id: "",
    keys: ['category_sidebar'],
    subtitle: "",
    title: "",
    description: "",
    button_text: "",
    link: "",
    order: 1,
    enabled: 1,
    image: "",
    mobile_image: "",
});

/* Load slide data on mount */
onMounted(() => {
    form.id = route.params.id;
    getSlider();
});

/* Fetch existing slide details */
const getSlider = async () => {
    try {
        const response = await axios.get(`/api/sliders/${form.id}/show`);
        const data = response.data.data;
        Object.assign(form, data);

        if (data.keys && Array.isArray(data.keys)) {
            form.keys = data.keys;
        } else if (data.key) {
            form.keys = data.key.split(',').map(k => k.trim()).filter(Boolean);
        }

        if (form.image) {
            previews.value = [getImageUrl(form.image)];
        }

        if (form.mobile_image) {
            mobilePreviews.value = [getImageUrl(form.mobile_image)];
            hadInitialMobileImage.value = true;
        } else {
            mobilePreviews.value = [];
            hadInitialMobileImage.value = false;
        }
        removeMobileImageFlag.value = false;
    } catch (error) {
        toast.error("Failed to fetch slide details");
    }
};

/* Remove mobile slider image */
const removeMobileImage = () => {
    mobileFileUpload.value = null;
    mobilePreviews.value = [];
    removeMobileImageFlag.value = true;
    mobileDropzoneKey.value += 1;
};

/* Update slide */
const updateSlide = async () => {
    if (!form.keys || form.keys.length === 0) {
        toast.error('Please select at least one placement / section.');
        return;
    }

    const hasExistingImage = previews.value && previews.value.length > 0 && previews.value[0];
    const hasNewUpload = fileUpload.value && fileUpload.value.length > 0 && fileUpload.value[0]?.file;

    if (!hasExistingImage && !hasNewUpload) {
        toast.error('Please upload an image for the slide.');
        return;
    }

    const payload = new FormData();
    if (!previews.value[0]) {
        payload.append('remove_image', 1);
    }

    for (const key in form) {
        if (key === 'keys') {
            form.keys.forEach(k => payload.append('keys[]', k));
        } else if (key !== "image" && key !== "mobile_image" && key !== "remove_mobile_image") {
            payload.append(key, String(form[key] ?? ""));
        }
    }

    if (fileUpload.value && fileUpload.value[0]?.file) {
        payload.append("image", fileUpload.value[0].file);
    }

    const hasNewMobileUpload = mobileFileUpload.value && mobileFileUpload.value.length > 0 && mobileFileUpload.value[0]?.file;
    if (hasNewMobileUpload) {
        payload.append("mobile_image", mobileFileUpload.value[0].file);
    } else if (removeMobileImageFlag.value || (hadInitialMobileImage.value && (!mobilePreviews.value || !mobilePreviews.value[0]))) {
        payload.append("remove_mobile_image", 1);
    }

    try {
        await axios.post(`/api/sliders/${form.id}`, payload, {
            headers: { "Content-Type": "multipart/form-data" },
        });
        router.push({ name: 'Sliders', query: { toast: 'Slide updated successfully!' } });
    } catch (error) {
        toast.validationError(error);
    }
};
</script>

<style scoped>
.multiselect-custom {
    --ms-tag-bg: #6f42c1;
    --ms-tag-color: #ffffff;
    --ms-ring-color: rgba(111, 66, 193, 0.25);
    --ms-border-color-active: #6f42c1;
}
</style>
