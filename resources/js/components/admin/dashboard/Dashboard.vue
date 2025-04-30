<template>
    <div class="admin-dashboard">
      <h1>Dashboard</h1>

      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">
            <i class="fas fa-user-md"></i>
          </div>
          <div class="stat-content">
            <h3>{{ stats.doctors }}</h3>
            <p>Bác sĩ</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="fas fa-calendar-check"></i>
          </div>
          <div class="stat-content">
            <h3>{{ stats.appointments }}</h3>
            <p>Lịch hẹn</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="fas fa-users"></i>
          </div>
          <div class="stat-content">
            <h3>{{ stats.users }}</h3>
            <p>Người dùng</p>
          </div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">
            <i class="fas fa-hospital"></i>
          </div>
          <div class="stat-content">
            <h3>{{ stats.departments }}</h3>
            <p>Chuyên khoa</p>
          </div>
        </div>
      </div>

      <div class="dashboard-charts">
        <!-- Thêm biểu đồ thống kê ở đây -->
      </div>

      <div class="recent-appointments">
        <h2>Lịch hẹn gần đây</h2>
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Bệnh nhân</th>
              <th>Bác sĩ</th>
              <th>Ngày</th>
              <th>Giờ</th>
              <th>Trạng thái</th>
              <th>Hành động</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="appointment in recentAppointments" :key="appointment.id">
              <td>{{ appointment.id }}</td>
              <td>{{ appointment.full_name }}</td>
              <td>{{ appointment.doctor.name }}</td>
              <td>{{ formatDate(appointment.appointment_date) }}</td>
              <td>{{ appointment.appointment_time }}</td>
              <td>
                <span :class="getStatusClass(appointment.status)">
                  {{ getStatusText(appointment.status) }}
                </span>
              </td>
              <td>
                <button class="btn btn-sm btn-info">
                  <i class="fas fa-eye"></i>
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </template>

  <script>
  import adminApi from '@/services/admin-api';
import axios from 'axios';

export default {
  data() {
    return {
      stats: {
        doctors: 0,
        appointments: 0,
        users: 0,
        departments: 0
      },
      recentAppointments: [],
      isLoading: false
    }
  },

  async created() {
    await this.loadAllData();
    this.setupEventListeners();
  },

  beforeUnmount() {
    this.cleanupEventListeners();
  },

  methods: {
    async loadAllData() {
      this.isLoading = true;
      try {
        // Gọi song song các API quan trọng
        const [dashboardRes, countRes] = await Promise.all([
          adminApi.getDashboardStats(),
          axios.get('/api/chuyen-khoa/count')
        ]);

        // Cập nhật state một cách rõ ràng
        this.stats = {
          ...dashboardRes.data.stats,
          departments: countRes.data.count
        };

        console.log('Dữ liệu đã tải:', this.stats);
      } catch (error) {
        console.error("Lỗi khi tải dữ liệu:", {
          error: error.message,
          response: error.response?.data
        });
        // Xử lý lỗi (có thể hiển thị thông báo cho người dùng)
      } finally {
        this.isLoading = false;
      }
    },

    setupEventListeners() {
      this.$eventBus.$on('department-updated', this.handleDepartmentUpdate);
    },

    cleanupEventListeners() {
      this.$eventBus.$off('department-updated', this.handleDepartmentUpdate);
    },

    async handleDepartmentUpdate(newCount) {
      try {
        // Cập nhật ngay lập tức để UX mượt mà
        this.stats.departments = newCount;

        // Đồng bộ với server (nếu cần)
        const res = await adminApi.getDepartmentCount();
        if (res.data.count !== newCount) {
          console.warn('Số lượng không khớp giữa client và server');
          this.stats.departments = res.data.count;
        }
      } catch (error) {
        console.error("Lỗi khi đồng bộ số lượng:", error);
      }
    },

    formatDate(dateString) {
      // Thêm logic format ngày nếu cần
      return new Date(dateString).toLocaleDateString();
    },

    getStatusClass(status) {
      const statusClasses = {
        pending: 'bg-warning',
        completed: 'bg-success',
        cancelled: 'bg-danger'
      };
      return statusClasses[status] || 'bg-info';
    },

    getStatusText(status) {
      const statusTexts = {
        pending: 'Đang chờ',
        completed: 'Hoàn thành',
        cancelled: 'Đã hủy'
      };
      return statusTexts[status] || status;
    }
  }
};
  </script>

  <style scoped>
  .admin-dashboard h1 {
    margin-bottom: 30px;
  }

  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
  }

  .stat-card {
    background-color: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
  }

  .stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 15px;
  }

  .stat-icon i {
    font-size: 24px;
    color: #495057;
  }

  .stat-content h3 {
    font-size: 24px;
    margin: 0;
    font-weight: 600;
  }

  .stat-content p {
    margin: 5px 0 0;
    color: #6c757d;
  }

  .dashboard-charts {
    margin-bottom: 30px;
  }

  .recent-appointments h2 {
    margin-bottom: 15px;
  }

  .table {
    width: 100%;
    border-collapse: collapse;
  }

  .table th, .table td {
    padding: 12px 15px;
    border-bottom: 1px solid #dee2e6;
  }

  .table thead th {
    background-color: #f8f9fa;
    font-weight: 600;
  }

  .badge {
    padding: 5px 10px;
    border-radius: 4px;
    font-weight: normal;
  }

  .bg-warning {
    background-color: #ffc107;
    color: #212529;
  }

  .bg-success {
    background-color: #28a745;
    color: white;
  }

  .bg-danger {
    background-color: #dc3545;
    color: white;
  }

  .bg-info {
    background-color: #17a2b8;
    color: white;
  }

  .btn-sm {
    padding: 4px 8px;
    font-size: 14px;
  }

  .btn-info {
    background-color: #17a2b8;
    color: white;
    border: none;
    cursor: pointer;
  }
  </style>
