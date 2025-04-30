<template>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <div class="admin-layout" style="display: flex;">
      <admin-sidebar />
      <div class="admin-content">
        <admin-header />
        <main class="admin-main">
          <router-view></router-view>
        </main>
        <admin-footer />
      </div>
    </div>
  </template>

  <script>
  import AdminSidebar from './Sidebar.vue';
  import AdminHeader from './Header.vue';
  import AdminFooter from './Footer.vue';

  export default {
    components: {
      AdminSidebar,
      AdminHeader,
      AdminFooter
    },
    mounted() {
    console.log(this.$el.classList);
  }
  }
  </script>

  <style>
  body {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  .admin-layout {
    display: flex;
    min-height: 100vh;
    all: unset;
    display: block;
    font-family: Raleway, "Helvetica Neue", Helvetica, Arial, sans-serif;
  }

  .admin-content {
    flex: 1;
    display: flex;
    flex-direction: column;
  }

  .admin-main {
    flex: 1;
    padding: 20px;
    background-color: #f8f9fa;
  }
  </style>
