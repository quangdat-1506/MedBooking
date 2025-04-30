<template>
    <div class="wrap p-t-0">
    <footer class="app-footer">

        <div class="copyright pull-left">Doctor Appointment Management System </div>

    </footer>
  </div>
  </template>

  <style scoped>
  .admin-sidebar {
    width: 250px;
    background-color: #343a40;
    color: white;
    height: 100vh;
    position: sticky;
    top: 0;
  }

  .sidebar-header {
    padding: 20px;
    border-bottom: 1px solid #495057;
  }

  .sidebar-menu ul {
    list-style: none;
    padding: 0;
    margin: 0;
  }

  .sidebar-menu li a {
    display: block;
    padding: 15px 20px;
    color: #adb5bd;
    text-decoration: none;
    transition: all 0.3s;
  }

  .sidebar-menu li a:hover,
  .sidebar-menu li a.router-link-active {
    background-color: #495057;
    color: white;
  }

  .sidebar-menu i {
    margin-right: 10px;
  }
  </style>
