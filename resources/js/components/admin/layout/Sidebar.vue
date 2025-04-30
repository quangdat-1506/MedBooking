<template>
    <div class="admin-sidebar">
      <div class="sidebar-header">
        <h3>MediCare Admin</h3>
      </div>
      <div class="sidebar-menu">
        <ul>
          <li>
            <router-link to="/admin/dashboard">
              <i class="fas fa-tachometer-alt"></i> Dashboard
            </router-link>
          </li>
          <li>
            <router-link to="/admin/departments">
              <i class="fas fa-hospital"></i> Chuyên khoa
            </router-link>
          </li>
          <li>
            <router-link to="/admin/doctors">
              <i class="fas fa-user-md"></i> Bác sĩ
            </router-link>
          </li>
          <li>
            <router-link to="/admin/appointments">
              <i class="fas fa-calendar-check"></i> Lịch hẹn
            </router-link>
          </li>
          <li>
            <router-link to="/admin/testimonials">
              <i class="fas fa-comment-dots"></i> Đánh giá
            </router-link>
          </li>
          <li>
            <router-link to="/admin/faqs">
              <i class="fas fa-question-circle"></i> FAQs
            </router-link>
          </li>
          <li>
            <router-link to="/admin/users">
              <i class="fas fa-users"></i> Người dùng
            </router-link>
          </li>
        </ul>
      </div>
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
    flex-shrink: 0;
    /* display: none; */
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
