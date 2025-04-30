<template>
    <form @submit.prevent="submitForm">
      <div class="form-group">
        <label for="name">Tên chuyên khoa</label>
        <input
          type="text"
          id="name"
          v-model.trim="formData.name"
          class="form-control"
          required
        >
      </div>

      <div class="form-group">
        <label for="description">Mô tả</label>
        <textarea
          id="description"
          class="form-control"
          v-model.trim="formData.description"
          rows="3"
        ></textarea>
      </div>

      <div class="form-group">
        <label for="icon">Icon (tên class hoặc URL)</label>
        <input
          type="text"
          id="icon"
          class="form-control"
          v-model.trim="formData.icon"
        >
        <small class="form-text text-muted" v-if="formData.icon">
          <i :class="formData.icon"></i> Preview (nếu là class icon)
        </small>
      </div>

      <div class="form-group form-check">
        <input
          type="checkbox"
          id="is_active"
          class="form-check-input"
          v-model="formData.is_active"
        >
        <label class="form-check-label" for="is_active">Hoạt động</label>
      </div>

      <div class="form-actions">
        <button type="button" class="btn btn-secondary" @click="cancelForm">Hủy</button>
        <button type="submit" class="btn btn-primary" :disabled="loading">
          <span v-if="loading">Đang lưu...</span>
          <span v-else>Lưu</span>
        </button>
      </div>
    </form>
  </template>

  <script>
  export default {
    name: 'DepartmentForm',
    props: {
      department: {
        type: Object,
        default: () => ({
          id: null,
          name: '',
          description: '',
          icon: '',
          is_active: true
        })
      },
      loading: {
        type: Boolean,
        default: false
      }
    },
    data() {
      return {
        formData: this.getInitialData()
      }
    },
    watch: {
        departments: {
        handler(newVal) {
        try {
            this.$emit('count-update', newVal.length);
        } catch (e) {
            console.error("Lỗi cập nhật:", e);
        }
        },
        deep: true
    }
    },
    methods: {
      getInitialData() {
        return {
          id: null,
          name: '',
          description: '',
          icon: '',
          is_active: true
        }
      },
      submitForm() {
        if (!this.formData.name.trim()) {
          this.$emit('error', 'Tên chuyên khoa không được để trống');
          return;
        }

        const formDataCopy = {
          ...this.formData,
          name: this.formData.name.trim(),
          description: this.formData.description.trim(),
          icon: this.formData.icon.trim()
        };

        this.$emit('submit', formDataCopy);
      },
      cancelForm() {
        this.$emit('cancel');
      }
    }
  }
  </script>

  <style scoped>
  .form-group {
    margin-bottom: 15px;
  }

  .form-control {
    display: block;
    width: 100%;
    padding: 8px 12px;
    font-size: 14px;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 4px;
  }

  .form-check {
    padding-left: 24px;
    position: relative;
  }

  .form-check-input {
    position: absolute;
    left: 0;
    top: 4px;
  }

  .form-text {
    display: block;
    margin-top: 5px;
    font-size: 12px;
  }

  .form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 20px;
  }

  .btn {
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    border: none;
    transition: opacity 0.3s;
  }

  .btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
  }

  .btn-primary {
    background-color: #007bff;
    color: white;
  }

  .btn-secondary {
    background-color: #6c757d;
    color: white;
  }
  </style>
