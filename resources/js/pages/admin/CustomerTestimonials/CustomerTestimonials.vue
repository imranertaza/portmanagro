<template>
    <DashboardHeader title="Customer Testimonials">
        <div class="d-flex justify-content-end align-items-center">
            <select v-model="perPage" @change="onPerPageChange" class="custom-select mr-2" style="width: auto;">
                <option :value="10">10 per page</option>
                <option :value="25">25 per page</option>
                <option :value="50">50 per page</option>
                <option :value="100">100 per page</option>
            </select>
            <SearchBox @search="onSearch" class="mr-2" />
            <button class="btn btn-primary" @click="showAddModal">
                <i class="fas fa-plus mr-1"></i> Add Customer Testimonial
            </button>
        </div>
    </DashboardHeader>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div v-if="loading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                        <p class="text-muted mt-2">Loading customer testimonials...</p>
                    </div>

                    <div v-else-if="!testimonials?.data || testimonials.data.length === 0" class="alert alert-info">
                        No customer testimonials found. Click "Add Customer Testimonial" to create one.
                    </div>

                    <div v-else>
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover mb-0">
                                        <thead class="thead-light">
                                            <tr class="align-middle">
                                                <th style="width: 50px;" class="text-center">#</th>
                                                <th style="width: 80px;" class="text-center">Photo</th>
                                                <th>Customer Name</th>
                                                <th>Designation / Location</th>
                                                <th style="width: 140px;">Rating</th>
                                                <th>Testimonial</th>
                                                <th style="width: 80px;" class="text-center">Order</th>
                                                <th style="width: 130px;" class="text-center">Status</th>
                                                <th style="width: 120px;" class="text-center">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr v-for="(item, index) in testimonials?.data" :key="item.id">
                                                <td class="align-middle text-center">{{ index + 1 }}</td>
                                                <td class="align-middle text-center">
                                                    <div v-if="item.avatar_url" class="position-relative d-inline-block">
                                                        <img :src="item.avatar_url" :alt="item.name"
                                                             class="rounded-circle border"
                                                             style="width: 44px; height: 44px; object-fit: cover;" />
                                                    </div>
                                                    <div v-else class="rounded-circle bg-light border d-inline-flex align-items-center justify-content-center text-secondary"
                                                         style="width: 44px; height: 44px; font-weight: bold; font-size: 14px;">
                                                        {{ getInitials(item.name) }}
                                                    </div>
                                                </td>
                                                <td class="align-middle font-weight-bold">
                                                    {{ item.name }}
                                                </td>
                                                <td class="align-middle text-muted">
                                                    {{ item.designation || '—' }}
                                                </td>
                                                <td class="align-middle text-nowrap">
                                                    <span class="text-warning font-weight-bold" style="letter-spacing: 2px;">
                                                        {{ '★'.repeat(item.rating || 5) }}
                                                    </span>
                                                    <span class="text-muted" style="letter-spacing: 2px;">
                                                        {{ '☆'.repeat(Math.max(0, 5 - (item.rating || 5))) }}
                                                    </span>
                                                    <small class="text-muted ml-1">({{ item.rating }}/5)</small>
                                                </td>
                                                <td class="align-middle">
                                                    <span :title="item.quote">
                                                        {{ truncateText(item.quote, 80) }}
                                                    </span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <span class="badge badge-light border">{{ item.sort_order }}</span>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <select v-model="item.status" @change="toggleStatus(item)"
                                                        class="custom-select custom-select-sm"
                                                        :class="item.status == 1 ? 'bg-success text-white' : 'bg-secondary text-white'"
                                                        style="cursor: pointer; font-weight: 500;">
                                                        <option :value="1">Active</option>
                                                        <option :value="0">Inactive</option>
                                                    </select>
                                                </td>
                                                <td class="align-middle text-center">
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-outline-info mr-1" @click="showEditModal(item)" title="Edit">
                                                            <i class="fas fa-pencil-alt"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger" @click="deleteItem(item)" title="Delete">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                                <Pagination :pData="testimonials" @page-change="fetchPage" class="mt-3 px-3" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hidden buttons to trigger bootstrap modal open/close without jQuery dependency -->
    <button ref="modalToggleBtn" class="d-none" data-toggle="modal" data-target="#customerTestimonialModal"></button>
    <button ref="modalCloseBtn" class="d-none" data-dismiss="modal" data-target="#customerTestimonialModal"></button>

    <!-- Add / Edit Modal -->
    <div class="modal fade" id="customerTestimonialModal" tabindex="-1" role="dialog" aria-labelledby="modalTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <form @submit.prevent="saveTestimonial">
                    <div class="modal-header">
                        <h5 class="modal-title font-weight-bold" id="modalTitle">
                            <i class="fas fa-quote-left mr-2 text-primary"></i>
                            {{ editMode ? 'Edit Customer Testimonial' : 'Add Customer Testimonial' }}
                        </h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="row">
                            <!-- Left Column: Fields -->
                            <div class="col-md-7">
                                <!-- Customer Name -->
                                <div class="form-group">
                                    <label for="name" class="font-weight-bold">
                                        Customer Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" id="name" v-model="form.name" class="form-control"
                                           placeholder="e.g. Nusrat J. or Rafiq A." required
                                           :class="{'is-invalid': errors.name}" />
                                    <div class="invalid-feedback" v-if="errors.name">{{ errors.name[0] }}</div>
                                </div>

                                <!-- Designation / Location -->
                                <div class="form-group">
                                    <label for="designation" class="font-weight-bold">
                                        Designation / Location
                                    </label>
                                    <input type="text" id="designation" v-model="form.designation" class="form-control"
                                           placeholder="e.g. Khulna, Dhaka, or Regular Customer"
                                           :class="{'is-invalid': errors.designation}" />
                                    <div class="invalid-feedback" v-if="errors.designation">{{ errors.designation[0] }}</div>
                                    <small class="text-muted">Displays under or next to the customer name on the homepage.</small>
                                </div>

                                <!-- Rating -->
                                <div class="form-group">
                                    <label for="rating" class="font-weight-bold">
                                        Rating <span class="text-danger">*</span>
                                    </label>
                                    <select id="rating" v-model.number="form.rating" class="custom-select" required
                                            :class="{'is-invalid': errors.rating}">
                                        <option :value="5">⭐⭐⭐⭐⭐ (5 Stars)</option>
                                        <option :value="4">⭐⭐⭐⭐ (4 Stars)</option>
                                        <option :value="3">⭐⭐⭐ (3 Stars)</option>
                                        <option :value="2">⭐⭐ (2 Stars)</option>
                                        <option :value="1">⭐ (1 Star)</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.rating">{{ errors.rating[0] }}</div>
                                </div>

                                <!-- Sort Order -->
                                <div class="form-group">
                                    <label for="sort_order" class="font-weight-bold">
                                        Display Order
                                    </label>
                                    <input type="number" id="sort_order" v-model.number="form.sort_order" class="form-control"
                                           min="0" placeholder="0" :class="{'is-invalid': errors.sort_order}" />
                                    <div class="invalid-feedback" v-if="errors.sort_order">{{ errors.sort_order[0] }}</div>
                                    <small class="text-muted">Lower numbers appear first on the homepage.</small>
                                </div>

                                <!-- Status -->
                                <div class="form-group">
                                    <label for="status" class="font-weight-bold">
                                        Status <span class="text-danger">*</span>
                                    </label>
                                    <select id="status" v-model.number="form.status" class="custom-select" required
                                            :class="{'is-invalid': errors.status}">
                                        <option :value="1">Active (Published on homepage)</option>
                                        <option :value="0">Inactive (Hidden from homepage)</option>
                                    </select>
                                    <div class="invalid-feedback" v-if="errors.status">{{ errors.status[0] }}</div>
                                </div>
                            </div>

                            <!-- Right Column: Avatar Upload & Preview -->
                            <div class="col-md-5">
                                <div class="card bg-light border p-3">
                                    <label class="font-weight-bold mb-2">
                                        Customer Photo (Optional)
                                    </label>

                                    <!-- Image Preview -->
                                    <div class="text-center my-3">
                                        <div v-if="imagePreview" class="position-relative d-inline-block">
                                            <img :src="imagePreview" alt="Customer Preview"
                                                 class="rounded-circle border shadow-sm"
                                                 style="width: 100px; height: 100px; object-fit: cover;" />
                                            <button type="button" class="btn btn-sm btn-danger position-absolute"
                                                    style="top: -5px; right: -5px; border-radius: 50%; padding: 2px 7px;"
                                                    @click="clearImage" title="Remove photo">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <div v-else-if="form.avatar_url && !removeAvatarFlag" class="position-relative d-inline-block">
                                            <img :src="form.avatar_url" alt="Customer Photo"
                                                 class="rounded-circle border shadow-sm"
                                                 style="width: 100px; height: 100px; object-fit: cover;" />
                                            <button type="button" class="btn btn-sm btn-danger position-absolute"
                                                    style="top: -5px; right: -5px; border-radius: 50%; padding: 2px 7px;"
                                                    @click="markRemoveAvatar" title="Remove photo">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                        <div v-else class="rounded-circle bg-white border d-inline-flex align-items-center justify-content-center text-muted mx-auto shadow-sm"
                                             style="width: 100px; height: 100px;">
                                            <i class="fas fa-user fa-3x text-secondary"></i>
                                        </div>
                                    </div>

                                    <!-- File Input -->
                                    <div class="custom-file mt-2">
                                        <input type="file" ref="fileInput" class="custom-file-input" id="avatarFile"
                                               accept="image/*" @change="onFileChange" />
                                        <label class="custom-file-label text-truncate" for="avatarFile">
                                            {{ selectedFileName || 'Choose image...' }}
                                        </label>
                                    </div>
                                    <small class="text-muted d-block mt-2">
                                        Formats: JPG, PNG, WEBP. Max size: 4MB. Square image recommended.
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- Testimonial Quote -->
                        <div class="form-group mt-3">
                            <label for="quote" class="font-weight-bold">
                                Testimonial / Review Text <span class="text-danger">*</span>
                            </label>
                            <textarea id="quote" v-model="form.quote" rows="4" class="form-control"
                                      placeholder="Write the customer's review or testimonial here..." required
                                      :class="{'is-invalid': errors.quote}"></textarea>
                            <div class="invalid-feedback" v-if="errors.quote">{{ errors.quote[0] }}</div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary font-weight-bold" :disabled="saving">
                            <span v-if="saving" class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true"></span>
                            <i v-else class="fas fa-save mr-1"></i>
                            {{ editMode ? 'Update Testimonial' : 'Save Testimonial' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, inject, onMounted } from 'vue';
import axios from 'axios';
import DashboardHeader from '@/components/DashboardHeader.vue';
import SearchBox from '@/components/SearchBox.vue';
import Pagination from '@/components/Paginations/Pagination.vue';
import { useToast } from '@/composables/useToast';
import { truncateText } from '@/layouts/helpers/helpers';

const toast = useToast();
const $swal = inject('$swal');

const testimonials = ref({ data: [] });
const loading = ref(true);
const saving = ref(false);
const perPage = ref(10);
const currentSearchTerm = ref('');
const editMode = ref(false);
const modalToggleBtn = ref(null);
const modalCloseBtn = ref(null);
const fileInput = ref(null);

const selectedFile = ref(null);
const selectedFileName = ref('');
const imagePreview = ref(null);
const removeAvatarFlag = ref(false);

const errors = ref({});

const defaultForm = () => ({
    id: null,
    name: '',
    designation: '',
    rating: 5,
    quote: '',
    sort_order: 0,
    status: 1,
    avatar: null,
    avatar_url: null,
});

const form = ref(defaultForm());

const getInitials = (name) => {
    if (!name) return 'C';
    const parts = name.trim().split(/\s+/);
    if (parts.length >= 2) {
        return (parts[0][0] + parts[1][0]).toUpperCase();
    }
    return parts[0].substring(0, 2).toUpperCase();
};

const fetchPage = async (page = 1) => {
    loading.value = true;
    try {
        const params = new URLSearchParams({
            page,
            per_page: perPage.value,
        });
        if (currentSearchTerm.value) {
            params.append('search', currentSearchTerm.value);
        }
        const res = await axios.get(`/api/customer-testimonials?${params.toString()}`);
        testimonials.value = res.data.data;
    } catch (error) {
        console.error('Failed to load customer testimonials:', error);
        toast.error('Failed to load customer testimonials.');
    } finally {
        loading.value = false;
    }
};

const onSearch = (term) => {
    currentSearchTerm.value = term;
    fetchPage(1);
};

const onPerPageChange = () => {
    fetchPage(1);
};

const onFileChange = (e) => {
    const file = e.target.files[0];
    if (file) {
        selectedFile.value = file;
        selectedFileName.value = file.name;
        removeAvatarFlag.value = false;
        const reader = new FileReader();
        reader.onload = (event) => {
            imagePreview.value = event.target.result;
        };
        reader.readAsDataURL(file);
    }
};

const clearImage = () => {
    selectedFile.value = null;
    selectedFileName.value = '';
    imagePreview.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const markRemoveAvatar = () => {
    removeAvatarFlag.value = true;
    clearImage();
};

const showAddModal = () => {
    editMode.value = false;
    form.value = defaultForm();
    clearImage();
    removeAvatarFlag.value = false;
    errors.value = {};
    if (modalToggleBtn.value) {
        modalToggleBtn.value.click();
    } else if (window.$ && typeof window.$('#customerTestimonialModal').modal === 'function') {
        window.$('#customerTestimonialModal').modal('show');
    }
};

const showEditModal = (item) => {
    editMode.value = true;
    form.value = { ...item };
    clearImage();
    removeAvatarFlag.value = false;
    errors.value = {};
    if (modalToggleBtn.value) {
        modalToggleBtn.value.click();
    } else if (window.$ && typeof window.$('#customerTestimonialModal').modal === 'function') {
        window.$('#customerTestimonialModal').modal('show');
    }
};

const closeModal = () => {
    if (modalCloseBtn.value) {
        modalCloseBtn.value.click();
    } else {
        const btn = document.querySelector('#customerTestimonialModal [data-dismiss="modal"]');
        if (btn) btn.click();
    }
    // Clean up backdrop safely
    setTimeout(() => {
        const modal = document.getElementById('customerTestimonialModal');
        if (modal && !modal.classList.contains('show')) {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
        }
    }, 250);
};

const saveTestimonial = async () => {
    if (saving.value) return;
    saving.value = true;
    errors.value = {};

    let isSuccess = false;

    try {
        const formData = new FormData();
        formData.append('name', form.value.name || '');
        formData.append('designation', form.value.designation || '');
        formData.append('rating', form.value.rating || 5);
        formData.append('quote', form.value.quote || '');
        formData.append('sort_order', form.value.sort_order ?? 0);
        formData.append('status', form.value.status ?? 1);

        if (selectedFile.value) {
            formData.append('avatar', selectedFile.value);
        }

        if (editMode.value) {
            if (removeAvatarFlag.value) {
                formData.append('remove_avatar', '1');
            }
            await axios.post(`/api/customer-testimonials/${form.value.id}`, formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            toast.success('Customer testimonial updated successfully!');
        } else {
            await axios.post('/api/customer-testimonials', formData, {
                headers: { 'Content-Type': 'multipart/form-data' },
            });
            toast.success('Customer testimonial created successfully!');
        }

        isSuccess = true;
    } catch (error) {
        console.error('Save testimonial error:', error);
        if (error.response && error.response.status === 422) {
            errors.value = error.response.data.errors || {};
            toast.error('Please check the form for validation errors.');
        } else {
            toast.error(error.response?.data?.message || 'Failed to save customer testimonial.');
        }
    } finally {
        saving.value = false;
    }

    if (isSuccess) {
        try {
            closeModal();
            await fetchPage();
        } catch (postErr) {
            console.error('Error closing modal or fetching page:', postErr);
        }
    }
};

const toggleStatus = async (item) => {
    try {
        const res = await axios.patch(`/api/customer-testimonials/${item.id}/toggle-status`);
        item.status = res.data.data.status;
        if (item.status === 1) {
            toast.success(res.data.message || 'Testimonial activated');
        } else {
            toast.info(res.data.message || 'Testimonial deactivated');
        }
    } catch (error) {
        console.error('Failed to toggle status:', error);
        toast.error('Failed to update status.');
        fetchPage();
    }
};

const deleteItem = async (item) => {
    const result = await $swal({
        title: `Delete testimonial from "${item.name}"?`,
        text: 'This action cannot be undone.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete',
        cancelButtonText: 'Cancel',
        reverseButtons: true,
    });

    if (result.isConfirmed) {
        try {
            await axios.delete(`/api/customer-testimonials/${item.id}`);
            toast.success('Customer testimonial deleted successfully!');
            fetchPage();
        } catch (error) {
            toast.error('Failed to delete customer testimonial.');
        }
    }
};

onMounted(() => {
    fetchPage();
});
</script>
