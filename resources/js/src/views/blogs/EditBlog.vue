<template>
    <div class="container mt-4">
      <h2 class="mb-3">Blog Images</h2>
  
      <div class="mb-3 d-flex gap-2">
        <button
          @click="deleteSelected"
          :disabled="!anySelected"
          class="btn btn-danger delete-btn"
        >
          Delete Selected
        </button>
  
        <button
          @click="saveChanges"
          :disabled="!anyChanged"
          class="btn btn-primary"
        >
          Save All Changes
        </button>
      </div>
  
      <div v-if="loading" class="text-center">Loading...</div>
  
      <div v-else class="row image-grid">
        <div
          v-for="(img, index) in images"
          :key="index"
          class="col-6 col-md-3 mb-4 position-relative image-item"
        >
          <!-- Checkbox -->
          <input type="checkbox" v-model="img.selected" class="position-absolute top-0 start-0 m-2 checkbox" />
  
          <!-- Image -->
          <img
            :src="img.newFilePreview || img.url"
            alt="Blog Image"
            class="img-fluid border rounded"
            style="width: 100%; height: 200px; object-fit: fill; cursor: pointer;"
            @click="deleteImage(img)"
          />
  
          <!-- Replace input -->
          <input
            type="file"
            @change="onFileChange($event, img)"
            class="form-control form-control-sm mt-2 replace-input"
          />
        </div>
      </div>
    </div>
  </template>
  
  <script>
  import axios from "axios";
  import Swal from "sweetalert2";
  axios.defaults.baseURL = "http://127.0.0.1:8000";
  
  export default {
    data() {
      return {
        images: [],
        loading: true,
      };
    },
    computed: {
      anySelected() {
        return this.images.some((img) => img.selected);
      },
      anyChanged() {
        return this.images.some((img) => img.newFile);
      },
    },
    mounted() {
      this.fetchImages();
    },
    methods: {
      async fetchImages() {
        this.loading = true;
        try {
          const response = await axios.get("/admin/blogs/images");
          if (response.status === 200) {
            this.images = response.data.map((img) => ({
              ...img,
              selected: false,
              newFile: null,
              newFilePreview: null,
            }));
          }
        } catch (error) {
          console.error("Error fetching images:", error);
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Failed to fetch images.",
          });
        } finally {
          this.loading = false;
        }
      },
  
      async deleteImage(img) {
        if (!confirm("Are you sure you want to delete this image?")) return;
  
        const formData = new FormData();
        formData.append("blog_id", img.blog_id);
        formData.append("filename", img.filename);
  
        this.loading = true;
        try {
          const response = await axios.post("/admin/blogs/images/delete", formData, {
            headers: { "Content-Type": "multipart/form-data" },
          });
  
          if (response.status === 200) {
            this.images = this.images.filter((i) => i !== img);
            Swal.fire({
              icon: "success",
              title: "Deleted",
              text: "Image deleted successfully.",
              timer: 1500,
              showConfirmButton: false,
            });
          }
        } catch (error) {
          console.error("Delete error:", error);
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Failed to delete image.",
          });
        } finally {
          this.loading = false;
        }
      },
  
      async deleteSelected() {
        const selectedImages = this.images.filter((img) => img.selected);
        if (!selectedImages.length) return;
        if (!confirm("Delete all selected images?")) return;
  
        const formData = new FormData();
        selectedImages.forEach((img, index) => {
          formData.append(`images[${index}][blog_id]`, img.blog_id);
          formData.append(`images[${index}][filename]`, img.filename);
        });
  
        this.loading = true;
        try {
          const response = await axios.post("/admin/blogs/images/delete-selected", formData, {
            headers: { "Content-Type": "multipart/form-data" },
          });
  
          if (response.status === 200) {
            this.images = this.images.filter((img) => !img.selected);
            Swal.fire({
              icon: "success",
              title: "Deleted",
              text: "Selected images deleted successfully.",
              timer: 1500,
              showConfirmButton: false,
            });
          }
        } catch (error) {
          console.error("Delete selected error:", error);
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Failed to delete selected images.",
          });
        } finally {
          this.loading = false;
        }
      },
  
      onFileChange(event, img) {
        const file = event.target.files[0];
        if (!file) return;
        img.newFile = file;
  
        const reader = new FileReader();
        reader.onload = (e) => (img.newFilePreview = e.target.result);
        reader.readAsDataURL(file);
      },
  
      async saveChanges() {
        const changedImages = this.images.filter((img) => img.newFile);
        if (!changedImages.length) return;
  
        this.loading = true;
        try {
          for (let img of changedImages) {
            const formData = new FormData();
            formData.append("blog_id", img.blog_id);
            formData.append("old_filename", img.filename);
            formData.append("new_image", img.newFile);
  
            const response = await axios.post("/admin/blogs/images/replace", formData, {
              headers: { "Content-Type": "multipart/form-data" },
            });
  
            if (response.status === 200) {
              img.url = response.data.new_url;
              img.filename = response.data.new_filename;
              img.newFile = null;
              img.newFilePreview = null;
            }
          }
  
          Swal.fire({
            icon: "success",
            title: "Updated",
            text: "All selected images have been updated!",
            timer: 2000,
            showConfirmButton: false,
          });
        } catch (error) {
          console.error("Update error:", error);
          Swal.fire({
            icon: "error",
            title: "Error",
            text: "Failed to update images.",
          });
        } finally {
          this.loading = false;
        }
      },
    },
  };
  </script>
  
  <style>
  .image-grid {
    margin-top: 20px;
  }
  
  .image-item {
    position: relative;
    border: 1px solid #ccc;
    padding: 5px;
    border-radius: 8px;
  }
  
  .checkbox {
    position: absolute;
    top: 5px;
    left: 5px;
    z-index: 2;
  }
  
  .replace-input {
    margin-top: 5px;
  }
  
  .delete-btn {
    cursor: pointer;
  }
  </style>
  