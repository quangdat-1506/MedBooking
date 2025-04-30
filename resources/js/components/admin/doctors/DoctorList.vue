<template>
  <div class="doctor-list">
      <div class="header">
          <h1>Danh sách bác sĩ</h1>
          <button class="add-button" @click="showAddForm">Thêm mới</button>
      </div>
      <div class="search-filter">
          <input type="text" v-model="searchQuery" placeholder="Tìm kiếm bác sĩ..." class="search-input">
          <select v-model="activeFilter" class="filter-select">
              <option value="all">Tất cả</option>
              <option value="active">Đang làm việc</option>
              <option value="inactive">Nghỉ việc</option>
          </select>
      </div>
      <table class="doctor-table">
          <thead>
              <tr>
                  <th>Họ tên</th>
                  <th>Ảnh</th>
                  <th>Chuyên khoa</th>
                  <th>Số điện thoại</th>
                  <th>Email</th>
                  <th>Trạng thái</th>
                  <th>Hành động</th>
              </tr>
          </thead>
          <tbody>
              <tr v-for="doctor in filteredDoctors" :key="doctor.id">
                  <td>{{ doctor.ho_ten }}</td>
                  <td>
                    <img :src="doctor.avatar_url || require('@/assets/default-avatar.png')"
                        alt="Avatar"
                        class="doctor-avatar">
                  </td>
                  <td>{{ doctor.ten_chuyen_khoa || 'Không xác định' }}</td> <!-- Hiển thị tên chuyên khoa -->
                  <td>{{ doctor.so_dien_thoai }}</td>
                  <td>{{ doctor.email }}</td>
                  <td :class="['status', doctor.active ? 'active' : 'inactive']">
                      {{ doctor.active ? 'Đang làm việc' : 'Nghỉ việc' }}
                  </td>
                  <td>
                      <button class="edit-btn" @click="editDoctor(doctor.id)">Sửa</button>
                      <button class="delete-btn" @click="confirmDelete(doctor.id)">Xóa</button>
                  </td>
              </tr>
          </tbody>
      </table>

      <!-- Modal thêm/sửa bác sĩ -->
      <div v-if="showForm" class="modal">
          <div class="modal-content">
              <h2>{{ formTitle }}</h2>
              <div class="form-group">
                  <label>Họ tên <span class="required">*</span></label>
                  <input type="text" v-model="currentDoctor.ho_ten" required>
              </div>
              <div class="form-group">
                  <label>Ảnh đại diện</label>
                  <input type="file" @change="handleFileUpload" accept="image/*">
              </div>
              <div class="form-group">
                  <label>Chuyên khoa <span class="required">*</span></label>
                  <select v-model="currentDoctor.chuyen_khoa_id" required>
                      <option v-for="specialty in specialties" :key="specialty.id" :value="specialty.id">
                          {{ specialty.ten_chuyen_khoa }}
                      </option>
                  </select>
              </div>
              <div class="form-group">
                  <label>Số điện thoại <span class="required">*</span></label>
                  <input type="text" v-model="currentDoctor.so_dien_thoai" required>
              </div>
              <div class="form-group">
                  <label>Email <span class="required">*</span></label>
                  <input type="email" v-model="currentDoctor.email" required>
              </div>
              <div class="form-group checkbox-group">
                  <input type="checkbox" v-model="currentDoctor.active">
                  <label>Đang làm việc</label>
              </div>
              <div class="form-actions">
                  <button class="cancel-btn" @click="closeForm">Hủy</button>
                  <button class="save-btn" @click="saveDoctor">Lưu</button>
              </div>
          </div>
      </div>

      <!-- Xác nhận xóa -->
      <div v-if="showDeleteConfirm" class="modal">
          <div class="modal-content">
            <h2>Xác nhận xóa</h2>
              <p>Bạn có chắc chắn muốn xóa bác sĩ này không?</p>
              <div class="confirm-actions">
                  <button class="cancel-btn" @click="showDeleteConfirm = false">Hủy</button>
                  <button class="confirm-btn" @click="deleteDoctor">Xác nhận</button>
              </div>
          </div>
      </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: 'DoctorList',
  data() {
      return {
          doctors: [],
          specialties: [], // Danh sách chuyên khoa
          currentDoctor: {
              id: null,
              ho_ten: '',
              avatar: null, // Thêm trường avatar
              chuyen_khoa_id: null,
              so_dien_thoai: '',
              email: '',
              active: false
          },
          showForm: false,
          showDeleteConfirm: false,
          doctorToDelete: null,
          searchQuery: '',
          activeFilter: 'all',
          formTitle: 'Thêm bác sĩ' // Tiêu đề cho modal
      };
  },
    computed: {
        filteredDoctors() {
            let result = this.doctors;

            // Lọc theo trạng thái
            if (this.activeFilter !== 'all') {
                const activeStatus = this.activeFilter === 'active';
                result = result.filter(d => d.active === activeStatus);
            }

            // Tìm kiếm theo họ tên, số điện thoại và email
            const query = this.searchQuery.toLowerCase();
            return result.filter(d =>
                d.ho_ten.toLowerCase().includes(query) ||
                d.so_dien_thoai.includes(query) ||
                d.email.toLowerCase().includes(query)
            );
        }
    },

  async created() {
      await this.fetchDoctors(); // Gọi hàm để lấy danh sách bác sĩ
      await this.fetchSpecialties(); // Gọi hàm để lấy danh sách chuyên khoa
  },
  methods: {
      async fetchDoctors() {
          try {
              const response = await axios.get('/api/doctors');
              this.doctors = response.data.map(doc => ({
                  id: doc.id,
                  ho_ten: doc.ho_ten,
                  avatar_url: doc.avatar_url, // Sử dụng avatar_url
                  chuyen_khoa_id: doc.chuyen_khoa_id,
                  so_dien_thoai: doc.so_dien_thoai,
                  email: doc.email,
                  active: doc.trang_thai === 'Đang làm việc'

              }));
          } catch (error) {
              console.error('Lỗi khi tải danh sách bác sĩ', error);
          }
      },
      async fetchSpecialties() {
          try {
              const response = await axios.get('/api/specialties');
              this.specialties = response.data;
          } catch (error) {
              console.error('Lỗi khi tải danh sách chuyên khoa', error);
          }
      },
      getSpecialtyName(id) {
          const specialty = this.specialties.find(s => s.id === id);
          return specialty ? specialty.ten_chuyen_khoa : 'Không xác định';
      },
      showAddForm() {
          this.currentDoctor = {
              id: null,
              ho_ten: '',
              avatar: null,
              chuyen_khoa_id: null,
              so_dien_thoai: '',
              email: '',
              active: true
          };
          this.formTitle = 'Thêm bác sĩ'; // Đặt tiêu đề cho modal
          this.showForm = true;
      },
      editDoctor(id) {
          const doctor = this.doctors.find(d => d.id === id);
          this.currentDoctor = { ...doctor };
          this.formTitle = 'Sửa bác sĩ'; // Đặt tiêu đề cho modal
          this.showForm = true;
      },
      closeForm() {
          this.showForm = false;
      },
      handleFileUpload(event) {
          const file = event.target.files[0];
          if (file) {
              // Kiểm tra loại file
              const validTypes = ['image/jpeg', 'image/png', 'image/jpg'];
              if (!validTypes.includes(file.type)) {
                  alert('Vui lòng chọn file hình ảnh (jpeg, png, jpg).');
                  return;
              }
              this.currentDoctor.avatar = file; // Lưu file vào currentDoctor
          }
      },
      async saveDoctor() {
        try {
            const formData = new FormData();
            formData.append('ho_ten', this.currentDoctor.ho_ten);
            formData.append('chuyen_khoa_id', this.currentDoctor.chuyen_khoa_id);
            formData.append('so_dien_thoai', this.currentDoctor.so_dien_thoai);
            formData.append('email', this.currentDoctor.email);
            formData.append('trang_thai', this.currentDoctor.active ? 'Đang làm việc' : 'Nghỉ việc');

            if (this.currentDoctor.avatar) {
                formData.append('avatar', this.currentDoctor.avatar);
            }

            let response;

            if (this.currentDoctor.id) {
                // Update bác sĩ
                response = await axios.post(`/api/doctors/${this.currentDoctor.id}?_method=PUT`, formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });

                // Cập nhật lại doctor trong danh sách
                const index = this.doctors.findIndex(d => d.id === this.currentDoctor.id);
                if (index !== -1) {
                    this.doctors[index] = {
                        ...this.doctors[index],
                        ...response.data, // Giả sử server trả về doctor đã cập nhật
                        active: response.data.trang_thai === 'Đang làm việc',
                        avatar_url: response.data.avatar_url || this.doctors[index].avatar_url
                    };
                }
            } else {
                // Thêm mới bác sĩ
                response = await axios.post('/api/doctors', formData, {
                    headers: { 'Content-Type': 'multipart/form-data' }
                });

                // Thêm vào danh sách
                this.doctors.push({
                    ...response.data,
                    active: response.data.trang_thai === 'Đang làm việc',
                    avatar_url: response.data.avatar_url
                });
            }

            alert('Lưu thành công!');
            this.closeForm();

            // Gọi lại hàm fetchDoctors để tải lại danh sách bác sĩ
            await this.fetchDoctors();
        } catch (error) {
            console.error('Lỗi khi lưu bác sĩ', error);
            alert('Có lỗi xảy ra. Vui lòng thử lại.');
        }
    },

      confirmDelete(id) {
          this.doctorToDelete = id;
          this.showDeleteConfirm = true;
      },
      async deleteDoctor() {
          try {
              await axios.delete(`/api/doctors/${this.doctorToDelete}`);
              this.doctors = this.doctors.filter(d => d.id !== this.doctorToDelete);
              alert('Xóa thành công!');
              this.showDeleteConfirm = false;
          } catch (error) {
              console.error('Lỗi khi xóa bác sĩ', error);
              alert('Có lỗi xảy ra. Vui lòng thử lại.');
          }
      }
  }
};
</script>

<style scoped>
.doctor-list {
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

.doctor-table {
    width: 100%;
    border-collapse: collapse;
}

.doctor-table th, .doctor-table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

.doctor-table th {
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
    background-color: rgba(0, 0, 0, 0.5);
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
.form-group input[type="tel"],
.form-group input[type="email"],
.form-group select {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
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

.doctor-avatar {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-preview {
    margin-top: 10px;
    max-width: 100px;
    max-height: 100px;
    border-radius: 5px;
}
</style>