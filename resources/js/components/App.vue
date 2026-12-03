<template>
  <div class="min-h-screen flex flex-col">
    <Navbar />
    <main class="flex-grow">
      <slot></slot>
    </main>
    <Footer />
  </div>
</template>

  <script>
  import Footer from "@/components/Home/Footer.vue";    
  import Navbar from "@/components/Home/Navbar.vue";
  import 'bootstrap-icons/font/bootstrap-icons.css';
  
  export default {
    components: { Footer, Navbar },
  };
  </script>