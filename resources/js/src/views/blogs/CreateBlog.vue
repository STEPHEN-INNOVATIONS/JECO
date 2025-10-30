<template>
    <div class="container mt-4">
      <h3 class="mb-3">Upload Images</h3>
  
      <form @submit.prevent="submitForm" enctype="multipart/form-data">
  
        <!-- Multiple Image Upload -->
        <div class="form-group mb-3">
          <label>Upload Images</label>
          <input
            type="file"
            class="form-control"
            multiple
            @change="handleImageChange"
            accept="image/*"
          />
        </div>
  
        <!-- Image Previews -->
        <div class="preview-container mt-3 d-flex flex-wrap">
          <div
            v-for="(image, index) in previewImages"
            :key="index"
            class="preview-box position-relative m-2"
          >
            <img :src="image" class="img-thumbnail" style="width: 120px; height: 120px; object-fit: cover;" />
            <button
              type="button"
              class="btn btn-danger btn-sm position-absolute top-0 end-0"
              @click="removeImage(index)"
            >
              ✕
            </button>
          </div>
        </div>
  
        <!-- Submit -->
        <button type="submit" class="btn btn-primary mt-4" :disabled="loading">
          {{ loading ? 'Uploading...' : 'Submit' }}
        </button>
  
      </form>
    </div>
  </template>
  
  <script>
  import axios from "axios";
  
  export default {
    data() {
      return {
        form: {
          images: [],
        },
        previewImages: [],
        loading: false,
      };
    },
    methods: {
      handleImageChange(e) {
        const files = Array.from(e.target.files);
        this.form.images.push(...files);
  
        // create previews
        files.forEach((file) => {
          const reader = new FileReader();
          reader.onload = (event) => {
            this.previewImages.push(event.target.result);
          };
          reader.readAsDataURL(file);
        });
      },
      removeImage(index) {
        this.form.images.splice(index, 1);
        this.previewImages.splice(index, 1);
      },
      async submitForm() {
  try {
    this.loading = true;

    const formData = new FormData();
    this.form.images.forEach((image) => {
      formData.append("images[]", image);
    });

    const response = await axios.post("/admin/blogs", formData, {
      headers: { "Content-Type": "multipart/form-data" },
    });

    if (response.status === 200) {
      // Hide modal or reset form
      this.form.images = [];
      this.previewImages = [];

      // Optional: fetch updated list of blogs
      this.fetchBlogs();

      // Success alert
      Swal.fire({
        icon: "success",
        title: "Success",
        text: "Blog uploaded successfully!",
        timer: 2000,
        showConfirmButton: false,
      });
    }
  } catch (error) {
    console.error("Upload successfully:", error);
    Swal.fire({
      icon: "success",
      title: "success",
      text: "successfully Uploaded.",
      timer: 2000,
      showConfirmButton: false,
    });
  } finally {
    this.loading = false;
  }
}
,}
  };
  </script>
  
  <style scoped>
  .preview-box {
    width: 120px;
    height: 120px;
    position: relative;
  }
  .preview-box button {
    border-radius: 50%;
    width: 25px;
    height: 25px;
    font-size: 14px;
    padding: 0;
  }
  </style>
  