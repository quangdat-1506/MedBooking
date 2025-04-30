<template>
  <nav id="app-navbar" class="navbar navbar-inverse navbar-fixed-top primary">
    <div class="navbar-container container-fluid">
      <div class="collapse navbar-collapse" id="app-navbar-collapse">

        <ul class="nav navbar-toolbar navbar-toolbar-left navbar-left" style="padding: 0">
          <li class="hidden-float hidden-menubar-top">
            <a href="javascript:void(0)" role="button" id="menubar-fold-btn" class="hamburger hamburger--arrowalt is-active js-hamburger">
              <span class="hamburger-box"><span class="hamburger-inner"></span></span>
            </a>
          </li>
          <li>
            <h3 class="page-title hidden-menubar-top hidden-float">Dashboard</h3>
          </li>
        </ul>

        <!-- Notification -->
        <ul class="nav navbar-toolbar navbar-toolbar-right navbar-right">
            <li class="dropdown">
                <div class="dropdown-toggle" role="button" @click.stop="toggleNotifications">
                <i class="infor fa-solid fa-bell" id="notification-bell"></i>
                </div>
                <transition name="rotate-dropdown">
                    <div class="media-group dropdown-menu animated" v-show="showNotifications">
                        <a href="#" class="media-group-item">
                        <div class="media" style="display:flex">
                            <div class="media-left">
                            <div class="avatar avatar-xs avatar-circle">
                                <!-- <img src="/placeholder.svg?height=30&width=30" alt=""> -->
                                <i class="fa-solid fa-user user"></i>
                                <i class="fa-solid fa-circle online"></i>
                            </div>
                            </div>
                            <div class="media-body">
                                <ul>
                                    <li>
                                        <h5 class="media-heading">New Appointment</h5>
                                        <small class="media-meta">611388102 at (2025-27-03 23:10:12)</small>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        </a>
                    </div>
                </transition>
            </li>

          <!-- Menu dropdown -->
          <li class="dropdown">
            <div class="dropdown-toggle" role="button" @click.stop="toggleMenu">
              <i class="fa-solid fa-bars" id="taskbar"></i>
            </div>
            <transition name="rotate-dropdown">
              <ul class="dropdown-menu animated" v-show="showMenu">
                <li><a href="#"><i class="fa-solid fa-user profile"></i>My Profile</a></li>
                <li><a href="#"><i class="fa-solid fa-pen-to-square update"></i>Change Password</a></li>
                <li><a href="#"><i class="fa-solid fa-right-from-bracket logout"></i>Logout</a></li>
              </ul>
            </transition>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</template>

<script>
export default {
  data() {
    // Đóng thông báo và menu từ đầu
    return {
      showNotifications: false,
      showMenu: false
    }
  },
  methods: {
    // Chuyển đổi thông báo (chỉ có 1 trong 2 được hiển thị)
    toggleNotifications() {
      this.showNotifications = !this.showNotifications;
      if (this.showNotifications) {
        this.showMenu = false;
      }
    },
    toggleMenu() {
      this.showMenu = !this.showMenu;
      if (this.showMenu) {
        this.showNotifications = false;
      }
    },
    // Click ra ngoài để đóng thông báo và menu
    closeDropdowns() {
      this.showNotifications = false;
      this.showMenu = false;
    }
  },
  mounted() {
    document.addEventListener('click', this.closeDropdowns);
  },
  beforeUnmount() {
    document.removeEventListener('click', this.closeDropdowns);
  }
}
</script>

<style scoped>
  .navbar {
    background-color: #188ae2;
  }

  .navbar-container .collapse ul li {
    list-style: none;
  }

  .navbar-container .collapse .navbar-left h3 {
    color: #fff;
  }

  .collapse {
    display: flex;
    justify-content: space-between;
    padding: 0 25px;
  }

  .navbar-right {
    display: flex;
  }

  .navbar-right li a i {
    color: #fff;
  }

  /* Dropdown styling */
  .dropdown {
    position: relative;
    margin-left: 15px;
  }

  .dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background-color: white;
    border-radius: 4px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    min-width: 260px;
    padding: 0 0;
    margin-top: 5px;
    transform-origin: top right;
  }

  .media-group-item {
    position: relative;
    display: block;
    padding: 5px 12px;
    background-color: #fff;
    border-bottom: 1px solid #f5f7f9;
    text-decoration: none !important;
    border-radius: 4px;
  }

  .media-group-item:hover {
    background-color: #f5f5f5;
  }

  .media-body ul {
    padding: 0 5px;
  }

  .media-body ul li {
    padding: 10px 0;
    border-bottom: 2px solid #f5f7f9;
  }

  .media-body .media-heading {
    margin-top: 4px;
    margin-bottom: 4px;
    font-weight: 500;
    color: #333;
    font-size: 14px;
  }

  .media-body .media-meta {
    padding: 10px 0;
    font-size: 12px !important;
    color: #777777;
  }

  .avatar-xs .status {
    width: 8px;
    height: 8px;
  }

  .media-left .avatar .user {
    color: #74bdca;
    margin-top: 12px;
    margin-right: 5px;
    font-size: 15px;
    border: 1px solid;
    padding: 7px;
    border-radius: 50%;
    position: relative;
  }

  .media-left .avatar .online {
    color: #10c469;
    font-size: 6px;
    position: absolute;
    margin-left: -11px;
    margin-top: 31px;
  }

  .dropdown-menu li {
    font-size: 15px;
  }

  .dropdown-menu li .profile,
  .dropdown-menu li .update,
  .dropdown-menu li .logout {
    padding-right: 14px;
    color: #333;
  }

  .dropdown-menu li:hover {
    background-color: #f5f5f5;
  }

  .dropdown-menu li a {
    display: block;
    color: #333;
    text-decoration: none;
    padding: 19px 16px;
    line-height: 20px;
    border-bottom: 2px solid #f5f7f9;
  }

  /* Animation for dropdown rotation - fixed typo and direction */
  .rotate-dropdown-enter-active,
  .rotate-dropdown-leave-active {
    transition: all 0.3s ease;
  }

  .rotate-dropdown-enter-from,
  .rotate-dropdown-leave-to {
    opacity: 0;
    transform: perspective(400px) rotateY(-90deg); /* Changed to negative for inward rotation */
  }

  .rotate-dropdown-enter-to,
  .rotate-dropdown-leave-from {
    opacity: 1;
    transform: perspective(400px) rotateY(0deg);
  }

  #notification-bell, #taskbar {
    cursor: pointer;
    color: white;
    font-size: 1.2rem;
    padding: 10px;
  }
</style>

