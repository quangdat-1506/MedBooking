<template>
    <div class="department-list">
      <div class="header">
        <h1>Danh sách chuyên khoa</h1>
        <button class="add-button" @click="showAddForm">Thêm mới</button>
      </div>

      <div class="search-filter">
        <input type="text" v-model="searchQuery" placeholder="Tìm kiếm chuyên khoa..." class="search-input">
        <select v-model="activeFilter" class="filter-select">
          <option value="all">Tất cả</option>
          <option value="active">Hoạt động</option>
          <option value="inactive">Ngừng hoạt động</option>
        </select>
      </div>

      <table class="department-table">
        <thead>
          <tr>
            <th>STT</th>
            <th>Tên chuyên khoa</th>
            <th>Mô tả</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="(department, index) in filteredDepartments" :key="department.id">
            <td>{{ index + 1 }}</td>
            <td>{{ department.name }}</td>
            <td>{{ department.description }}</td>
            <td>
              <span :class="['status', department.active ? 'active' : 'inactive']">
                {{ department.active ? 'Hoạt động' : 'Ngừng hoạt động' }}
              </span>
            </td>
            <td>
              <button class="edit-btn" @click="editDepartment(department.id)">Sửa</button>
              <button class="delete-btn" @click="confirmDelete(department.id)">Xóa</button>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Add/Edit Form Modal -->
      <div v-if="showForm" class="modal">
        <div class="modal-content">
          <h2>{{ formTitle }}</h2>
          <form @submit.prevent="saveDepartment">
            <div class="form-group">
              <label>Tên chuyên khoa <span class="required">*</span></label>
              <input type="text" v-model="currentDepartment.name" required>
            </div>
            <div class="form-group">
              <label>Mô tả</label>
              <textarea v-model="currentDepartment.description"></textarea>
            </div>
            <div class="form-group checkbox-group">
              <input type="checkbox" id="active" v-model="currentDepartment.active">
              <label for="active">Hoạt động</label>
            </div>
            <div class="form-actions">
              <button type="button" class="cancel-btn" @click="closeForm">Hủy</button>
              <button type="submit" class="save-btn">Lưu</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Delete Confirmation Modal -->
      <div v-if="showDeleteConfirm" class="modal">
        <div class="modal-content">
          <h2>Xác nhận xóa</h2>
          <p>Bạn có chắc chắn muốn xóa chuyên khoa này?</p>
          <div class="confirm-actions">
            <button class="cancel-btn" @click="showDeleteConfirm = false">Hủy</button>
            <button class="confirm-btn" @click="deleteDepartment">Xác nhận</button>
          </div>
        </div>
      </div>
    </div>
  </template>

  <script>
  import axios from 'axios';

  export default {
    name: 'DepartmentList',
    data() {
      return {
        departments: [],
        searchQuery: '',
        activeFilter: 'all',
        showForm: false,
        formTitle: 'Thêm chuyên khoa mới',
        currentDepartment: {
          id: null,
          name: '',
          description: '',
          active: true
        },
        showDeleteConfirm: false,
        departmentToDelete: null
      }
    },
    async created() {
        await this.fetchDepartments();
    },
    computed: {
      filteredDepartments() {
        let result = this.departments;

        // Filter by search query
        if (this.searchQuery) {
          const query = this.searchQuery.toLowerCase();
          result = result.filter(d =>
            d.name.toLowerCase().includes(query) ||
            d.description.toLowerCase().includes(query)
          );
        }

        // Filter by active status
        if (this.activeFilter !== 'all') {
          const activeStatus = this.activeFilter === 'active';
          result = result.filter(d => d.active === activeStatus);
        }

        return result;
      }
    },
    methods: {
        async fetchDepartments() {
            try {
                const response = await axios.get('/api/departments');
                this.departments = response.data.map(dept => ({
                    id: dept.id,
                    name: dept.ten_chuyen_khoa,
                    description: dept.mo_ta,
                    active: dept.trang_thai === 'Hoạt động'
                }));
            } catch (error) {
                console.error('Lỗi khi tải danh sách', error);
            }
        },
      showAddForm() {
        this.currentDepartment = {
          id: null,
          name: '',
          description: '',
          active: true
        };
        this.formTitle = 'Thêm chuyên khoa mới';
        this.showForm = true;
      },
      editDepartment(id) {
        const department = this.departments.find(d => d.id === id);
        if (department) {
          this.currentDepartment = { ...department };
          this.formTitle = 'Sửa chuyên khoa';
          this.showForm = true;
        }
      },
      async saveDepartment() {
        try {
            if (this.currentDepartment.id) {
                const response = await axios.put(`/api/departments/${this.currentDepartment.id}`, {
                    ten_chuyen_khoa: this.currentDepartment.name,
                    mo_ta: this.currentDepartment.description,
                    trang_thai: this.currentDepartment.active ? 'Hoạt động' : 'Ngừng hoạt động'
                });

                const index = this.departments.findIndex(d => d.id === this.currentDepartment.id);
                this.departments.splice(index, 1, {
                    id: response.data.id,
                    name: response.data.ten_chuyen_khoa,
                    description: response.data.mo_ta,
                    active: response.data.trang_thai === 'Hoạt động'
                });
            } else {
                const response = await axios.post('/api/departments', {
                    ten_chuyen_khoa: this.currentDepartment.name,
                    mo_ta: this.currentDepartment.description,
                    trang_thai: this.currentDepartment.active ? 'Hoạt động' : 'Ngừng hoạt động'
                });

                this.departments.push({
                    id: response.data.id,
                    name: response.data.ten_chuyen_khoa,
                    description: response.data.mo_ta,
                    active: response.data.trang_thai === 'Hoạt động'
                });
            }
            this.closeForm();
            alert('Luu thành công!');
        } catch (error) {
            console.error('Lỗi khi lưu chuyên khoa', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
        }
      },
      closeForm() {
        this.showForm = false;
      },
      confirmDelete(id) {
        this.departmentToDelete = id;
        this.showDeleteConfirm = true;
      },
      async deleteDepartment() {
        try {
            await axios.delete(`/api/departments/${this.departmentToDelete}`);
            this.departments = this.departments.filter(d => d.id !== this.departmentToDelete);
            this.showDeleteConfirm = false;
            alert('Xóa thành công!');
        } catch (error) {
            console.error('Lỗi khi xóa chuyên khoa', error);

            if (error.response && error.response.data && error.response.data.message) {
              alert(error.response.data.message);
            } else {
              alert('Có lỗi xảy ra. Vui lòng thử lại.');
            }
        }
      }
    }
  }
  </script>

  <style scoped>
  .department-list {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
  }

  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .add-button {
    background-color: #4CAF50;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .search-filter {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
  }

  .search-input, .filter-select {
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .search-input {
    flex: 1;
  }

  .filter-select {
    width: 200px;
  }

  .department-table {
    width: 100%;
    border-collapse: collapse;
  }

  .department-table th, .department-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
  }

  .department-table th {
    background-color: #f2f2f2;
  }

  .status {
    padding: 5px 10px;
    border-radius: 4px;
    font-size: 0.9em;
  }

  .status.active {
    background-color: #dff0d8;
    color: #3c763d;
  }

  .status.inactive {
    background-color: #f2dede;
    color: #a94442;
  }

  .edit-btn, .delete-btn {
    padding: 5px 10px;
    margin-right: 5px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .edit-btn {
    background-color: #5bc0de;
    color: white;
  }

  .delete-btn {
    background-color: #d9534f;
    color: white;
  }

  .modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 1000;
  }

  .modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 5px;
    width: 500px;
    max-width: 90%;
  }

  .form-group {
    margin-bottom: 15px;
  }

  .form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
  }

  .form-group input[type="text"],
  .form-group textarea {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
  }

  .form-group textarea {
    height: 100px;
  }

  .checkbox-group {
    display: flex;
    align-items: center;
  }

  .checkbox-group input {
    margin-right: 10px;
  }

  .form-actions, .confirm-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
  }

  .cancel-btn, .confirm-btn, .save-btn {
    padding: 8px 15px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  .cancel-btn {
    background-color: #f0f0f0;
  }

  .save-btn, .confirm-btn {
    background-color: #5cb85c;
    color: white;
  }

  .required {
    color: red;
  }
  </style>
