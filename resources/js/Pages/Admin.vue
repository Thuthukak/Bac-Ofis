<template>
    <!-- <Layout :seo="seo"> -->
      <div class="container-fluid p-0">
        <div class="row min-vh-100 m-0">
          <!-- Hero Image (8 columns) -->
          <div class="col-md-8 d-none d-md-block p-0">
            <img 
            :src="seo.hero_image" 
            alt="Hero Image" 
            class="w-100 min-vh-100 object-fit-cover mb-5">
          </div>
  
          <!-- Auth Form (4 columns) -->
          <div class="col-md-4 d-flex bg-white align-items-center justify-content-center p-0">
            <div class="w-100  p-4">
                <div class="d-flex justify-content-center mb-4 mt-1">
                  <img :src="seo.logo" alt="Logo" style="max-width: 150px;">
                </div>
              <h2 class="text-center text-dark fw-bold mb-5">
                {{ isLogin ? "Admin Login" : "Register as Admin" }}
              </h2>

              <!-- General/server error banner -->
              <div v-if="serverError" class="alert alert-danger py-2" role="alert">
                {{ serverError }}
              </div>
  
              <form @submit.prevent="handleSubmit" novalidate>
                <div class="mb-3">
                  <label class="form-label text-dark">Email</label>
                  <input
                    v-model.trim="form.email"
                    type="email"
                    class="form-control"
                    :class="{ 'is-invalid': errors.email }"
                    @blur="validateField('email')"
                  >
                  <div class="invalid-feedback" v-if="errors.email">{{ errors.email }}</div>
                </div>
  
                <div class="mb-3">
                  <label class="form-label text-dark">Password</label>
                  <input
                    v-model="form.password"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': errors.password }"
                    @blur="validateField('password')"
                  >
                  <div class="invalid-feedback" v-if="errors.password">{{ errors.password }}</div>
                </div>

                <div v-if="!isLogin" class="mb-3">
                  <label class="form-label text-dark">Confirm Password</label>
                  <input
                    v-model="form.password_confirmation"
                    type="password"
                    class="form-control"
                    :class="{ 'is-invalid': errors.password_confirmation }"
                    @blur="validateField('password_confirmation')"
                  >
                  <div class="invalid-feedback" v-if="errors.password_confirmation">
                    {{ errors.password_confirmation }}
                  </div>
                </div>

                <!-- Forgot Password (Only in login mode) -->
                <!-- <div v-if="isLogin" class="mb-3 text-end">
                  <a href="forgot-password" class="text-decoration-none text-primary">Forgot Password?</a>
                </div> -->
  
                <!-- Extra fields for registration -->
                <div v-if="!isLogin" class="mb-3">
                  <label class="form-label">Full Name</label>
                  <input
                    v-model.trim="form.name"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': errors.name }"
                    @blur="validateField('name')"
                  >
                  <div class="invalid-feedback" v-if="errors.name">{{ errors.name }}</div>
                </div>
  
                <div v-if="!isLogin" class="mb-3">
                  <label class="form-label">Phone Number</label>
                  <input
                    v-model.trim="form.phone"
                    type="text"
                    class="form-control"
                    :class="{ 'is-invalid': errors.phone }"
                    @blur="validateField('phone')"
                  >
                  <div class="invalid-feedback" v-if="errors.phone">{{ errors.phone }}</div>
                </div>
  
                <button type="submit" class="apex-btn apex-btn-primary border w-100" :disabled="submitting">
                  <span v-if="submitting" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                  {{ isLogin ? "Login" : "Register" }}
                </button>
              </form>

              <!-- <div class="text-center mt-3">
                <a href="#" class="text-white text-decoration-none" @click.prevent="toggleForm">
                  {{ isLogin ? "Need an account? Register" : "Already have an account? Login" }}
                </a>
              </div> -->

            </div>
          </div>
        </div>
      </div>
    <!-- </Layout> -->
  </template>
  
  <script>
  import Layout from "../Layouts/HomeLayout.vue";
  import { ref, reactive } from "vue";
  import axios from "axios";
  
  export default {
    components: {
      Layout,
    },
    props: {
      seo: Object,
    },
    setup() {
      const isLogin = ref(true);
      const submitting = ref(false);
      const serverError = ref("");

      const form = ref({
        email: "",
        password: "",
        password_confirmation: "",
        name: "",
        phone: ""
      });

      const errors = reactive({
        email: "",
        password: "",
        password_confirmation: "",
        name: "",
        phone: ""
      });

      const EMAIL_REGEX = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      // At least one letter, one number, min 8 chars
      const PASSWORD_REGEX = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;
      const PHONE_REGEX = /^\+?[0-9\s\-()]{7,15}$/;

      const clearErrors = () => {
        Object.keys(errors).forEach((key) => (errors[key] = ""));
      };

      // Validates a single field and sets/clears its error message.
      // Returns true if the field is valid.
      const validateField = (field) => {
        const value = form.value[field];

        switch (field) {
          case "email":
            if (!value) {
              errors.email = "Email is required.";
            } else if (!EMAIL_REGEX.test(value)) {
              errors.email = "Please enter a valid email address.";
            } else {
              errors.email = "";
            }
            break;

          case "password":
            if (!value) {
              errors.password = "Password is required.";
            } else if (!isLogin.value && !PASSWORD_REGEX.test(value)) {
              errors.password = "Password must be at least 8 characters and include a letter and a number.";
            } else if (isLogin.value && value.length < 1) {
              errors.password = "Password is required.";
            } else {
              errors.password = "";
            }
            // Re-check confirmation whenever password changes (registration only)
            if (!isLogin.value && form.value.password_confirmation) {
              validateField("password_confirmation");
            }
            break;

          case "password_confirmation":
            if (!isLogin.value) {
              if (!value) {
                errors.password_confirmation = "Please confirm your password.";
              } else if (value !== form.value.password) {
                errors.password_confirmation = "Passwords do not match.";
              } else {
                errors.password_confirmation = "";
              }
            }
            break;

          case "name":
            if (!isLogin.value) {
              if (!value) {
                errors.name = "Full name is required.";
              } else if (value.length < 2) {
                errors.name = "Please enter your full name.";
              } else {
                errors.name = "";
              }
            }
            break;

          case "phone":
            if (!isLogin.value) {
              if (!value) {
                errors.phone = "Phone number is required.";
              } else if (!PHONE_REGEX.test(value)) {
                errors.phone = "Please enter a valid phone number.";
              } else {
                errors.phone = "";
              }
            }
            break;
        }

        return !errors[field];
      };

      // Validates all relevant fields for the current mode.
      // Returns true if the whole form is valid.
      const validateForm = () => {
        const fieldsToCheck = isLogin.value
          ? ["email", "password"]
          : ["email", "password", "password_confirmation", "name", "phone"];

        let isValid = true;
        fieldsToCheck.forEach((field) => {
          const fieldValid = validateField(field);
          if (!fieldValid) isValid = false;
        });

        return isValid;
      };

      const toggleForm = () => {
        isLogin.value = !isLogin.value;
        clearErrors();
        serverError.value = "";
      };

      const handleSubmit = async () => {
        serverError.value = "";

        if (!validateForm()) {
          return; // Stop submission if client-side validation fails
        }

        submitting.value = true;

        try {
          const endpoint = isLogin.value ? "/login" : "/register";
          const response = await axios.post(endpoint, form.value);

          console.log(response.data);

          // Redirect to the appropriate page after login/register
          window.location.href = "/admin/dashboard";
        } catch (error) {
          console.error("Error:", error);

          // Surface server-side validation errors if present (e.g. Laravel 422 response)
          if (error.response && error.response.status === 422 && error.response.data.errors) {
            const serverErrors = error.response.data.errors;
            Object.keys(serverErrors).forEach((field) => {
              if (field in errors) {
                errors[field] = Array.isArray(serverErrors[field])
                  ? serverErrors[field][0]
                  : serverErrors[field];
              }
            });
          } else if (error.response && error.response.data && error.response.data.message) {
            serverError.value = error.response.data.message;
          } else {
            serverError.value = "Something went wrong. Please try again.";
          }
        } finally {
          submitting.value = false;
        }
      };

  
      return {
        isLogin,
        form,
        errors,
        submitting,
        serverError,
        toggleForm,
        handleSubmit,
        validateField
      };
    }
  };
  </script>
  
  <style scoped>
  /* Remove spacing between navbar/footer and content */

  .container-fluid {
    height: 100vh;
    overflow: hidden;
  }
  
  .row {
    min-height: 100vh;
  }
  
  .col-md-8 img {
    height: 100vh;
    object-fit: cover;
  }
  
  /* Adjust form width on smaller screens */
  @media (max-width: 768px) {
    .w-75 {
      width: 100% !important;
    }
  }
  </style>