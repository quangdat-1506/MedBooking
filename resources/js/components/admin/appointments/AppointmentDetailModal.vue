<template>
    <div class="modal-overlay" @click.self="closeModal">
      <div class="modal-content">
        <button class="close-button" @click="closeModal">&times;</button>
        <h2>Chi tiết lịch hẹn #{{ appointment.id }}</h2>

        <div class="detail-section">
          <div class="detail-row">
            <span class="detail-label">Bệnh nhân:</span>
            <span class="detail-value">{{ appointment.user.name }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Bác sĩ:</span>
            <span class="detail-value">{{ appointment.doctor.name }} ({{ appointment.doctor.specialty }})</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Ngày hẹn:</span>
            <span class="detail-value">{{ formatDate(appointment.appointment_date) }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Giờ hẹn:</span>
            <span class="detail-value">{{ appointment.appointment_time }}</span>
          </div>
          <div class="detail-row">
            <span class="detail-label">Trạng thái:</span>
            <span :class="'status-' + appointment.status">
              {{ getStatusText(appointment.status) }}
            </span>
          </div>
          <div class="detail-row" v-if="appointment.reason">
            <span class="detail-label">Lý do khám:</span>
            <span class="detail-value">{{ appointment.reason }}</span>
          </div>
        </div>

        <div class="modal-actions">
          <button @click="closeModal" class="cancel-btn">Đóng</button>
        </div>
      </div>
    </div>
  </template>

  <script>
  export default {
    props: {
      appointment: {
        type: Object,
        required: true
      }
    },
    methods: {
      closeModal() {
        this.$emit('close')
      },
      formatDate(dateString) {
        const options = { year: 'numeric', month: 'long', day: 'numeric' }
        return new Date(dateString).toLocaleDateString('vi-VN', options)
      },
      getStatusText(status) {
        const statusText = {
          pending: 'Chờ xác nhận',
          confirmed: 'Đã xác nhận',
          completed: 'Đã hoàn thành',
          cancelled: 'Đã hủy'
        }
        return statusText[status] || status
      }
    }
  }
  </script>

  <style scoped>
  .modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .modal-content {
    background-color: white;
    padding: 25px;
    border-radius: 8px;
    width: 500px;
    max-width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    position: relative;
  }

  .close-button {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 20px;
    background: none;
    border: none;
    cursor: pointer;
  }

  .detail-section {
    margin: 20px 0;
  }

  .detail-row {
    display: flex;
    margin-bottom: 10px;
  }

  .detail-label {
    font-weight: bold;
    width: 120px;
  }

  .detail-value {
    flex: 1;
  }

  .status-pending {
    color: #FF9800;
  }
  .status-confirmed {
    color: #4CAF50;
  }
  .status-completed {
    color: #2196F3;
  }
  .status-cancelled {
    color: #F44336;
  }

  .modal-actions {
    display: flex;
    justify-content: flex-end;
    margin-top: 20px;
  }

  .cancel-btn {
    padding: 8px 16px;
    background-color: #6c757d;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .cancel-btn:hover {
    background-color: #5a6268;
  }
  </style>
