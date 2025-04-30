<!-- DepartmentDetail.vue -->
<template>
    <div class="department-detail">
      <div class="card">
        <div class="card-header">
          <h2>Chi tiết chuyên khoa</h2>
          <button class="btn btn-sm btn-close" @click="closeDetail">
            <i class="fas fa-times"></i>
          </button>
        </div>
        <div class="card-body">
          <div class="department-info">
            <div class="row">
              <div class="col-md-3">
                <div class="department-icon">
                  <span v-if="department.icon">{{ department.icon }}</span>
                  <i v-else class="fas fa-hospital" style="font-size: 5rem;"></i>
                </div>
              </div>
              <div class="col-md-9">
                <h3>{{ department.name }}</h3>
                <p class="status-badge">
                  <span :class="department.is_active ? 'badge bg-success' : 'badge bg-danger'">
                    {{ department.is_active ? 'Hoạt động' : 'Không hoạt động' }}
                  </span>
                </p>
                <div class="description">
                  <h4>Mô tả:</h4>
                  <p>{{ department.description || 'Không có mô tả' }}</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn btn-secondary" @click="closeDetail">
            <i class="fas fa-arrow-left"></i> Quay lại
          </button>
          <button class="btn btn-primary" @click="editDepartment">
            <i class="fas fa-edit"></i> Chỉnh sửa
          </button>
        </div>
      </div>
    </div>
  </template>

  <script>
  export default {
    props: {
      department: {
        type: Object,
        required: true
      }
    },
    methods: {
      closeDetail() {
        this.$emit('close');
      },
      editDepartment() {
        this.$emit('edit', this.department);
      }
    }
  }
  </script>

  <style scoped>
  .department-detail {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 1050;
    padding: 20px;
  }

  .card {
    width: 800px;
    max-width: 95%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    background-color: #fff;
  }

  .card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #dee2e6;
  }

  .card-body {
    flex: 1;
    overflow-y: auto;
    padding: 20px;
  }

  .card-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 15px 20px;
    border-top: 1px solid #dee2e6;
  }

  .department-icon {
    font-size: 5rem;
    text-align: center;
    margin-bottom: 20px;
  }

  .description {
    margin-top: 20px;
  }

  .description h4 {
    margin-bottom: 10px;
  }

  .status-badge {
    margin-bottom: 15px;
  }

  .btn-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: #6c757d;
    cursor: pointer;
  }

  .btn-close:hover {
    color: #495057;
  }
  </style>
