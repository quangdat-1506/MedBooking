<template>
    <div class="appointment-list">
      <div class="header">
        <h1>Danh sách lịch hẹn</h1>
      </div>

      <div class="search-filter">
        <input
          type="text"
          v-model="searchQuery"
          placeholder="Tìm kiếm lịch hẹn..."
          class="search-input"
        >
        <select v-model="statusFilter" class="filter-select">
          <option value="all">Tất cả</option>
          <option value="pending">Chờ xác nhận</option>
          <option value="confirmed">Đã xác nhận</option>
          <option value="completed">Đã hoàn thành</option>
          <option value="cancelled">Đã hủy</option>
        </select>
      </div>

      <table class="appointment-table">
        <thead>
          <tr>
            <th>STT</th>
            <th>Bệnh nhân</th>
            <th>Bác sĩ</th>
            <th>Chuyên khoa</th>
            <th>Ngày hẹn</th>
            <th>Giờ hẹn</th>
            <th>Trạng thái</th>
            <th>Lý do khám</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(appointment, index) in filteredAppointments" :key="appointment.id">
            <td>{{ index + 1 }}</td>
            <td>{{ appointment.patient_name }}</td>
            <td>{{ appointment.doctor_name }}</td>
            <td>{{ appointment.specialty_name }}</td>
            <td>{{ formatDate(appointment.appointment_date) }}</td>
            <td>{{ appointment.appointment_time }}</td>
            <td>
              <span :class="['status', appointment.status]">
                {{ getStatusText(appointment.status) }}
              </span>
            </td>
            <td>{{ appointment.reason }}</td>
          </tr>
        </tbody>
      </table>

      <!-- Empty state -->
      <div v-if="filteredAppointments.length === 0" class="empty-state">
        <p>Không có lịch hẹn nào</p>
      </div>
    </div>
  </template>

  <script>
  import axios from 'axios';

  export default {
    name: 'AppointmentList',
    data() {
      return {
        appointments: [],
        searchQuery: '',
        statusFilter: 'all'
      }
    },
    async created() {
      await this.fetchAppointments();
    },
    computed: {
      filteredAppointments() {
        let result = this.appointments;

        // Filter by search query
        if (this.searchQuery) {
          const query = this.searchQuery.toLowerCase();
          result = result.filter(a =>
            a.patient_name.toLowerCase().includes(query) ||
            a.doctor_name.toLowerCase().includes(query) ||
            a.specialty_name.toLowerCase().includes(query) ||
            a.reason.toLowerCase().includes(query)
          );
        }

        // Filter by status
        if (this.statusFilter !== 'all') {
          result = result.filter(a => a.status === this.statusFilter);
        }

        return result;
      }
    },
    methods: {
      async fetchAppointments() {
        try {
          const response = await axios.get('/api/appointments');
          this.appointments = response.data;
        } catch (error) {
          console.error('Lỗi khi tải danh sách lịch hẹn:', error);
        }
      },
      formatDate(dateString) {
        const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
        return new Date(dateString).toLocaleDateString('vi-VN', options);
      },
      getStatusText(status) {
        const statusText = {
          pending: 'Chờ xác nhận',
          confirmed: 'Đã xác nhận',
          completed: 'Đã hoàn thành',
          cancelled: 'Đã hủy'
        };
        return statusText[status] || status;
      }
    }
  }
  </script>

  <style scoped>
  .appointment-list {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .header {
    margin-bottom: 20px;
  }

  .header h1 {
    font-size: 24px;
    color: #333;
  }

  .search-filter {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
  }

  .search-input, .filter-select {
    padding: 8px 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
  }

  .search-input {
    flex: 1;
    max-width: 400px;
  }

  .filter-select {
    width: 200px;
  }

  .appointment-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  .appointment-table th,
  .appointment-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
  }

  .appointment-table th {
    background-color: #f8f9fa;
    font-weight: 600;
    color: #495057;
  }

  .status {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 500;
    display: inline-block;
  }

  .status.pending {
    background-color: #fff3cd;
    color: #856404;
  }

  .status.confirmed {
    background-color: #d4edda;
    color: #155724;
  }

  .status.completed {
    background-color: #d1ecf1;
    color: #0c5460;
  }

  .status.cancelled {
    background-color: #f8d7da;
    color: #721c24;
  }

  .empty-state {
    text-align: center;
    padding: 40px 20px;
    background-color: #f8f9fa;
    border-radius: 4px;
  }

  .empty-state p {
    color: #6c757d;
    font-size: 16px;
  }

  @media (max-width: 768px) {
    .search-filter {
      flex-direction: column;
      gap: 10px;
    }

    .search-input,
    .filter-select {
      width: 100%;
      max-width: 100%;
    }

    .appointment-table {
      display: block;
      overflow-x: auto;
    }
  }
  </style>
