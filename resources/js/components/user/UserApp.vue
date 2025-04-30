<template>
    <div class="app">
      <!-- Header -->
      <header class="header">
        <div class="container">
          <div class="header-wrapper">
            <div class="logo">
              <i class="fas fa-heartbeat"></i>
              <span>MediCare</span>
            </div>
            <nav class="main-nav" :class="{ 'active': mobileMenuOpen }">
              <ul>
                <li><a href="#" class="active">Trang chủ</a></li>
                <li><a href="#services">Dịch vụ</a></li>
                <li><a href="#doctors">Bác sĩ</a></li>
                <li><a href="#appointment">Đặt lịch</a></li>
                <li><a href="#about">Giới thiệu</a></li>
                <li><a href="#contact">Liên hệ</a></li>
              </ul>
            </nav>
            <div class="header-actions">
              <button class="btn btn-outline" @click="showLoginModal = true">
                <i class="fas fa-sign-in-alt"></i> Đăng nhập
              </button>
              <button class="mobile-menu-toggle" @click="toggleMobileMenu">
                <i class="fas" :class="mobileMenuOpen ? 'fa-times' : 'fa-bars'"></i>
              </button>
            </div>
          </div>
        </div>
      </header>

      <!-- Hero Section -->
      <section class="hero">
        <div class="container">
          <div class="hero-content">
            <h1>Chăm sóc sức khỏe <span>tận tâm</span> cho gia đình bạn</h1>
            <p>Đặt lịch khám bệnh trực tuyến dễ dàng, nhanh chóng và tiện lợi. Không cần xếp hàng chờ đợi.</p>
            <div class="hero-buttons">
              <a href="#appointment" class="btn btn-primary">
                <i class="fas fa-calendar-check"></i> Đặt lịch ngay
              </a>
              <a href="#services" class="btn btn-secondary">
                <i class="fas fa-info-circle"></i> Tìm hiểu thêm
              </a>
            </div>
          </div>
          <div class="hero-image">
            <img src="https://img.freepik.com/free-vector/doctor-examining-patient-illustrated_23-2148856559.jpg" alt="Doctor with patient">
          </div>
        </div>
      </section>

      <!-- Stats Section -->
      <section class="stats">
        <div class="container">
          <div class="stats-grid">
            <div class="stat-item">
              <div class="stat-icon">
                <i class="fas fa-user-md"></i>
              </div>
              <div class="stat-number">50+</div>
              <div class="stat-text">Bác sĩ chuyên khoa</div>
            </div>
            <div class="stat-item">
              <div class="stat-icon">
                <i class="fas fa-hospital"></i>
              </div>
              <div class="stat-number">10+</div>
              <div class="stat-text">Chuyên khoa</div>
            </div>
            <div class="stat-item">
              <div class="stat-icon">
                <i class="fas fa-users"></i>
              </div>
              <div class="stat-number">10,000+</div>
              <div class="stat-text">Bệnh nhân hài lòng</div>
            </div>
            <div class="stat-item">
              <div class="stat-icon">
                <i class="fas fa-calendar-check"></i>
              </div>
              <div class="stat-number">24/7</div>
              <div class="stat-text">Hỗ trợ trực tuyến</div>
            </div>
          </div>
        </div>
      </section>

      <!-- Services Section -->
      <section id="services" class="services">
        <div class="container">
          <div class="section-header">
            <h2>Dịch vụ của chúng tôi</h2>
            <p>Chúng tôi cung cấp đa dạng các dịch vụ y tế chất lượng cao</p>
          </div>
          <div class="services-grid">
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-stethoscope"></i>
              </div>
              <h3>Khám tổng quát</h3>
              <p>Kiểm tra sức khỏe toàn diện với các bác sĩ giàu kinh nghiệm và thiết bị hiện đại.</p>
            </div>
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-heartbeat"></i>
              </div>
              <h3>Khám chuyên khoa</h3>
              <p>Đội ngũ bác sĩ chuyên khoa giỏi trong nhiều lĩnh vực như tim mạch, thần kinh, nhi khoa...</p>
            </div>
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-procedures"></i>
              </div>
              <h3>Phẫu thuật</h3>
              <p>Dịch vụ phẫu thuật với công nghệ tiên tiến và đội ngũ y bác sĩ hàng đầu.</p>
            </div>
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-tooth"></i>
              </div>
              <h3>Nha khoa</h3>
              <p>Chăm sóc răng miệng toàn diện từ khám định kỳ đến các thủ thuật phức tạp.</p>
            </div>
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-eye"></i>
              </div>
              <h3>Nhãn khoa</h3>
              <p>Khám và điều trị các vấn đề về mắt với thiết bị chẩn đoán hiện đại.</p>
            </div>
            <div class="service-card">
              <div class="service-icon">
                <i class="fas fa-brain"></i>
              </div>
              <h3>Tâm lý trị liệu</h3>
              <p>Tư vấn và điều trị các vấn đề về sức khỏe tâm thần với các chuyên gia tâm lý.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- How It Works Section -->
      <section class="how-it-works">
        <div class="container">
          <div class="section-header">
            <h2>Quy trình đặt lịch</h2>
            <p>Đặt lịch khám bệnh trực tuyến chỉ với 4 bước đơn giản</p>
          </div>
          <div class="steps">
            <div class="step">
              <div class="step-number">1</div>
              <div class="step-icon">
                <i class="fas fa-user-plus"></i>
              </div>
              <h3>Đăng ký tài khoản</h3>
              <p>Tạo tài khoản cá nhân để quản lý lịch khám và hồ sơ bệnh án.</p>
            </div>
            <div class="step">
              <div class="step-number">2</div>
              <div class="step-icon">
                <i class="fas fa-search"></i>
              </div>
              <h3>Chọn bác sĩ</h3>
              <p>Tìm và chọn bác sĩ phù hợp với nhu cầu khám bệnh của bạn.</p>
            </div>
            <div class="step">
              <div class="step-number">3</div>
              <div class="step-icon">
                <i class="fas fa-calendar-alt"></i>
              </div>
              <h3>Chọn lịch khám</h3>
              <p>Chọn ngày và giờ phù hợp với lịch trình cá nhân của bạn.</p>
            </div>
            <div class="step">
              <div class="step-number">4</div>
              <div class="step-icon">
                <i class="fas fa-check-circle"></i>
              </div>
              <h3>Xác nhận đặt lịch</h3>
              <p>Nhận thông báo xác nhận qua email hoặc SMS.</p>
            </div>
          </div>
        </div>
      </section>

      <!-- Doctors Section -->
      <section id="doctors" class="doctors">
        <div class="container">
          <div class="section-header">
            <h2>Đội ngũ bác sĩ</h2>
            <p>Gặp gỡ đội ngũ bác sĩ chuyên nghiệp của chúng tôi</p>
          </div>
          <div class="doctors-filter">
            <!-- <button
              v-for="dept in departments"
              :key="dept.id"
              @click="filterDoctors(dept.id)"
              :class="{ 'active': selectedDepartment === dept.id }"
              class="filter-btn"
            >
              {{ dept.name }}
            </button> -->
            <ul>
              <li v-for="department in departments" :key="department.id ">
                {{ department.ten_chuyen_khoa }}
              </li>
            </ul>
          </div>
          <div class="doctors-grid">
            <div class="doctor-card" v-for="doctor in filteredDoctors" :key="doctor.id">
              <div class="doctor-image">
                <img :src="doctor.image" :alt="doctor.name">
              </div>
              <div class="doctor-info">
                <h3>{{ doctor.name }}</h3>
                <p class="doctor-specialty">{{ doctor.specialization }}</p>
                <!-- <div class="doctor-rating">
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star"></i>
                  <i class="fas fa-star-half-alt"></i>
                  <span>({{ doctor.reviewCount }})</span>
                </div> -->

                <div v-for="doctor in filteredDoctors" :key="doctor.id" class="doctor-rating">
                  <img :src="doctor.image" alt="Doctor Image">
                  <div>
                    <h4>{{ doctor.name }}</h4>
                    <h4>{{ doctor.specialization }}</h4>
                    <h4>{{ doctor.description }}</h4>
                  </div>
                </div>
                <p class="doctor-description">{{ doctor.description }}</p>
                <div class="doctor-actions">
                  <button class="btn btn-outline btn-sm" @click="viewDoctorProfile(doctor)">
                    <i class="fas fa-user-md"></i> Xem hồ sơ
                  </button>
                  <button class="btn btn-primary btn-sm" @click="bookWithDoctor(doctor)">
                    <i class="fas fa-calendar-plus"></i> Đặt lịch
                  </button>
                </div>
              </div>
            </div>
          </div>
          <div class="view-all-doctors">
            <button class="btn btn-secondary">
              Xem tất cả bác sĩ <i class="fas fa-arrow-right"></i>
            </button>
          </div>
        </div>
      </section>

      <!-- Appointment Section -->
      <section id="appointment" class="appointment">
        <div class="container">
          <div class="appointment-wrapper">
            <div class="appointment-content">
              <div class="section-header">
                <h2>Đặt lịch khám</h2>
                <p>Điền thông tin để đặt lịch khám với bác sĩ của chúng tôi</p>
              </div>
              <form @submit.prevent="submitAppointment" class="appointment-form">
                <div class="form-row">
                  <div class="form-group">
                    <label for="fullName">
                      <i class="fas fa-user"></i> Họ và tên
                    </label>
                    <input
                      type="text"
                      id="fullName"
                      v-model="appointmentForm.fullName"
                      placeholder="Nhập họ và tên của bạn"
                      required
                    >
                  </div>
                  <div class="form-group">
                    <label for="phone">
                      <i class="fas fa-phone"></i> Số điện thoại
                    </label>
                    <input
                      type="tel"
                      id="phone"
                      v-model="appointmentForm.phone"
                      placeholder="Nhập số điện thoại"
                      required
                    >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="email">
                      <i class="fas fa-envelope"></i> Email
                    </label>
                    <input
                      type="email"
                      id="email"
                      v-model="appointmentForm.email"
                      placeholder="Nhập địa chỉ email"
                      required
                    >
                  </div>
                  <div class="form-group">
                    <label for="dob">
                      <i class="fas fa-calendar-alt"></i> Ngày sinh
                    </label>
                    <input
                      type="date"
                      id="dob"
                      v-model="appointmentForm.dob"
                      required
                    >
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="department">
                      <i class="fas fa-hospital"></i> Chuyên khoa
                    </label>
                    <select
                      id="department"
                      v-model="appointmentForm.department"
                      @change="loadDoctorsForAppointment"
                      required
                    >
                      <option value="" disabled selected>Chọn chuyên khoa</option>
                      <option v-for="department in departments" :key="department.id" :value="department.id">
                        {{ department.ten_chuyen_khoa }}
                      </option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label for="doctor">
                      <i class="fas fa-user-md"></i> Bác sĩ
                    </label>
                    <select
                      id="doctor"
                      v-model="appointmentForm.doctor"
                      @change="onDoctorChange"
                      required
                    >
                      <option value="" disabled>Chọn bác sĩ</option>
                      <option v-for="doctor in filteredDoctors" :key="doctor.id" :value="doctor.id">
                        {{ doctor.name }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="form-row">
                  <div class="form-group">
                    <label for="appointmentDate">
                      <i class="fas fa-calendar-day"></i> Ngày khám
                    </label>
                    <input
                      type="date"
                      id="appointmentDate"
                      v-model="appointmentForm.appointmentDate"
                      :min="minDate"
                      @change="onDateChange"
                      required
                    >
                  </div>
                  <div class="form-group">
                    <label for="appointmentTime">
                      <i class="fas fa-clock"></i> Giờ khám
                    </label>
                    <select
                      id="appointmentTime"
                      v-model="appointmentForm.appointmentTime"
                      required
                    >
                      <option value="" disabled>Chọn giờ khám</option>
                      <option v-for="slot in timeSlots" :key="slot.value" :value="slot.value">
                        {{ slot.label }}
                      </option>
                    </select>
                  </div>
                </div>
                <div class="form-group">
                  <label for="reason">
                    <i class="fas fa-comment-medical"></i> Lý do khám
                  </label>
                  <textarea
                    id="reason"
                    v-model="appointmentForm.reason"
                    placeholder="Mô tả triệu chứng hoặc lý do khám bệnh"
                    rows="3"
                    required
                  ></textarea>
                </div>
                <div class="form-actions">
                  <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-calendar-check"></i> Xác nhận đặt lịch
                  </button>
                </div>
              </form>
            </div>
            <div class="appointment-image">
              <img src="https://img.freepik.com/free-vector/doctor-online-consultation-concept_74855-7527.jpg" alt="Online doctor consultation">
              <div class="appointment-contact">
                <h3>Cần hỗ trợ?</h3>
                <p>Liên hệ với chúng tôi qua:</p>
                <div class="contact-info">
                  <div class="contact-item">
                    <i class="fas fa-phone-alt"></i>
                    <span>0123 456 789</span>
                  </div>
                  <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <span>support@medicare.vn</span>
                  </div>
                  <div class="contact-item">
                    <i class="fas fa-comment-dots"></i>
                    <span>Chat trực tuyến</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Testimonials Section -->
      <section class="testimonials">
        <div class="container">
          <div class="section-header">
            <h2>Đánh giá từ bệnh nhân</h2>
            <p>Những gì bệnh nhân nói về chúng tôi</p>
          </div>
          <div class="testimonials-slider">
            <div class="testimonial-card" v-for="(testimonial, index) in testimonials" :key="index">
              <div class="testimonial-rating">
                <i class="fas fa-star" v-for="star in 5" :key="star"></i>
              </div>
              <p class="testimonial-text">{{ testimonial.text }}</p>
              <div class="testimonial-author">
                <div class="author-image">
                  <img :src="testimonial.image" :alt="testimonial.name">
                </div>
                <div class="author-info">
                  <h4>{{ testimonial.name }}</h4>
                  <p>{{ testimonial.role }}</p>
                </div>
              </div>
            </div>
          </div>
          <div class="testimonial-dots">
            <span class="dot active"></span>
            <span class="dot"></span>
            <span class="dot"></span>
          </div>
        </div>
      </section>

      <!-- FAQ Section -->
      <section class="faq">
        <div class="container">
          <div class="section-header">
            <h2>Câu hỏi thường gặp</h2>
            <p>Giải đáp những thắc mắc phổ biến</p>
          </div>
          <div class="faq-container">
            <div class="faq-item" v-for="(item, index) in faqs" :key="index" :class="{ 'active': item.isOpen }">
              <div class="faq-question" @click="toggleFaq(index)">
                <h3>{{ item.question }}</h3>
                <i class="fas" :class="item.isOpen ? 'fa-minus' : 'fa-plus'"></i>
              </div>
              <div class="faq-answer" v-show="item.isOpen">
                <p>{{ item.answer }}</p>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- App Download Section -->
      <section class="app-download">
        <div class="container">
          <div class="app-download-wrapper">
            <div class="app-content">
              <h2>Tải ứng dụng MediCare</h2>
              <p>Quản lý lịch khám, xem hồ sơ bệnh án và nhận thông báo trực tiếp trên điện thoại của bạn.</p>
              <div class="app-features">
                <div class="app-feature">
                  <i class="fas fa-calendar-alt"></i>
                  <span>Đặt lịch dễ dàng</span>
                </div>
                <div class="app-feature">
                  <i class="fas fa-bell"></i>
                  <span>Nhận thông báo</span>
                </div>
                <div class="app-feature">
                  <i class="fas fa-file-medical"></i>
                  <span>Xem hồ sơ bệnh án</span>
                </div>
                <div class="app-feature">
                  <i class="fas fa-video"></i>
                  <span>Tư vấn trực tuyến</span>
                </div>
              </div>
              <div class="app-buttons">
                <a href="#" class="app-button">
                  <i class="fab fa-google-play"></i>
                  <div>
                    <span>TẢI XUỐNG TỪ</span>
                    <strong>Google Play</strong>
                  </div>
                </a>
                <a href="#" class="app-button">
                  <i class="fab fa-apple"></i>
                  <div>
                    <span>TẢI XUỐNG TỪ</span>
                    <strong>App Store</strong>
                  </div>
                </a>
              </div>
            </div>
            <div class="app-image">
              <img src="https://img.freepik.com/free-vector/medical-app-concept-illustration_114360-2630.jpg" alt="MediCare App">
            </div>
          </div>
        </div>
      </section>

      <!-- Contact Section -->
      <section id="contact" class="contact">
        <div class="container">
          <div class="contact-wrapper">
            <div class="contact-info">
              <h2>Liên hệ với chúng tôi</h2>
              <p>Chúng tôi luôn sẵn sàng hỗ trợ bạn 24/7</p>
              <div class="contact-methods">
                <div class="contact-method">
                  <div class="method-icon">
                    <i class="fas fa-map-marker-alt"></i>
                  </div>
                  <div class="method-details">
                    <h3>Địa chỉ</h3>
                    <p>123 Đường Nguyễn Văn Linh, Quận 7, TP. Hồ Chí Minh</p>
                  </div>
                </div>
                <div class="contact-method">
                  <div class="method-icon">
                    <i class="fas fa-phone-alt"></i>
                  </div>
                  <div class="method-details">
                    <h3>Điện thoại</h3>
                    <p>0123 456 789</p>
                    <p>0987 654 321</p>
                  </div>
                </div>
                <div class="contact-method">
                  <div class="method-icon">
                    <i class="fas fa-envelope"></i>
                  </div>
                  <div class="method-details">
                    <h3>Email</h3>
                    <p>info@medicare.vn</p>
                    <p>support@medicare.vn</p>
                  </div>
                </div>
                <div class="contact-method">
                  <div class="method-icon">
                    <i class="fas fa-clock"></i>
                  </div>
                  <div class="method-details">
                    <h3>Giờ làm việc</h3>
                    <p>Thứ 2 - Thứ 6: 8:00 - 20:00</p>
                    <p>Thứ 7 - Chủ nhật: 8:00 - 18:00</p>
                  </div>
                </div>
              </div>
              <div class="social-media">
                <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
                <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
              </div>
            </div>
            <div class="contact-form-container">
              <form class="contact-form">
                <h3>Gửi tin nhắn cho chúng tôi</h3>
                <div class="form-group">
                  <label for="contactName">Họ và tên</label>
                  <input type="text" id="contactName" placeholder="Nhập họ và tên của bạn" required>
                </div>
                <div class="form-group">
                  <label for="contactEmail">Email</label>
                  <input type="email" id="contactEmail" placeholder="Nhập địa chỉ email" required>
                </div>
                <div class="form-group">
                  <label for="contactSubject">Tiêu đề</label>
                  <input type="text" id="contactSubject" placeholder="Nhập tiêu đề tin nhắn" required>
                </div>
                <div class="form-group">
                  <label for="contactMessage">Tin nhắn</label>
                  <textarea id="contactMessage" rows="5" placeholder="Nhập nội dung tin nhắn" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                  <i class="fas fa-paper-plane"></i> Gửi tin nhắn
                </button>
              </form>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer -->
      <footer class="footer">
        <div class="container">
          <div class="footer-top">
            <div class="footer-column">
              <div class="footer-logo">
                <i class="fas fa-heartbeat"></i>
                <span>MediCare</span>
              </div>
              <p>Hệ thống đặt lịch khám bệnh trực tuyến hàng đầu Việt Nam, kết nối bệnh nhân với đội ngũ y bác sĩ chuyên nghiệp.</p>
              <div class="footer-social">
                <a href="#"><i class="fab fa-facebook-f"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
              </div>
            </div>
            <div class="footer-column">
              <h3>Liên kết nhanh</h3>
              <ul class="footer-links">
                <li><a href="#">Trang chủ</a></li>
                <li><a href="#services">Dịch vụ</a></li>
                <li><a href="#doctors">Bác sĩ</a></li>
                <li><a href="#appointment">Đặt lịch</a></li>
                <li><a href="#about">Giới thiệu</a></li>
                <li><a href="#contact">Liên hệ</a></li>
              </ul>
            </div>
            <div class="footer-column">
              <h3>Dịch vụ</h3>
              <ul class="footer-links">
                <li><a href="#">Khám tổng quát</a></li>
                <li><a href="#">Khám chuyên khoa</a></li>
                <li><a href="#">Nha khoa</a></li>
                <li><a href="#">Nhãn khoa</a></li>
                <li><a href="#">Tâm lý trị liệu</a></li>
                <li><a href="#">Phẫu thuật</a></li>
              </ul>
            </div>
            <div class="footer-column">
              <h3>Bản tin</h3>
              <p>Đăng ký nhận thông tin về các chương trình khám sức khỏe và ưu đãi mới nhất.</p>
              <form class="footer-subscribe">
                <input type="email" placeholder="Nhập email của bạn">
                <button type="submit"><i class="fas fa-paper-plane"></i></button>
              </form>
            </div>
          </div>
          <div class="footer-bottom">
            <p>&copy; 2023 MediCare. Tất cả quyền được bảo lưu.</p>
            <div class="footer-bottom-links">
              <a href="#">Điều khoản sử dụng</a>
              <a href="#">Chính sách bảo mật</a>
            </div>
          </div>
        </div>
      </footer>

      <!-- Login Modal -->
      <div class="modal-overlay" v-if="showLoginModal">
        <div class="modal-container">
          <div class="login-modal">
            <div class="modal-header">
              <h3>Đăng nhập</h3>
              <button class="modal-close" @click="showLoginModal = false">
                <i class="fas fa-times"></i>
              </button>
            </div>
            <div class="modal-body">
              <form class="login-form" @submit.prevent="login">
                <div class="form-group">
                  <label for="loginEmail">Email</label>
                  <input type="email" id="loginEmail" placeholder="Nhập email của bạn" required>
                </div>
                <div class="form-group">
                  <label for="loginPassword">Mật khẩu</label>
                  <input type="password" id="loginPassword" placeholder="Nhập mật khẩu" required>
                </div>
                <div class="form-check">
                  <input type="checkbox" id="rememberMe">
                  <label for="rememberMe">Ghi nhớ đăng nhập</label>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                  <i class="fas fa-sign-in-alt"></i> Đăng nhập
                </button>
              </form>
              <div class="login-divider">
                <span>Hoặc đăng nhập với</span>
              </div>
              <div class="social-login">
                <button class="btn-social btn-facebook">
                  <i class="fab fa-facebook-f"></i> Facebook
                </button>
                <button class="btn-social btn-google">
                  <i class="fab fa-google"></i> Google
                </button>
              </div>
              <div class="login-footer">
                <p>Chưa có tài khoản? <a href="#" @click.prevent="showRegisterModal">Đăng ký ngay</a></p>
                <p><a href="#">Quên mật khẩu?</a></p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </template>

<script>
  import axios from 'axios';

  export default {
    name: 'App',
    data() {
      return {
        mobileMenuOpen: false,
        showLoginModal: false,
        showRegisterModal: false,
        selectedDepartment: 0, 
        departments: [],
        doctors: [],
        availableDoctors: [],
        timeSlots: [
          { value: '09:00', label: '9:00' },
          { value: '09:30', label: '9:30' },
          { value: '10:00', label: '10:00' },
          { value: '10:30', label: '10:30' },
          { value: '11:00', label: '11:00' },
          { value: '11:30', label: '11:30' },
          { value: '13:00', label: '13:00' },
          { value: '13:30', label: '13:30' },
          { value: '14:00', label: '14:00' },
          { value: '14:30', label: '14:30' },
          { value: '15:00', label: '15:00' },
          { value: '15:30', label: '15:30' },
          { value: '16:00', label: '16:00' }
        ],
        appointmentForm: {
          fullName: '',
          phone: '',
          email: '',
          dob: '',
          department: '',
          doctor: '',
          appointmentDate: '',
          appointmentTime: [],
          reason: ''
        },
        testimonials: [
          {
            name: 'Nguyễn Văn A',
            role: 'Giáo viên',
            image: 'https://randomuser.me/api/portraits/men/32.jpg',
            text: 'Tôi rất hài lòng với dịch vụ tại MediCare. Bác sĩ rất tận tâm và chuyên nghiệp. Quy trình đặt lịch trực tuyến rất thuận tiện, giúp tôi tiết kiệm thời gian chờ đợi.'
          },
          {
            name: 'Trần Thị B',
            role: 'Kế toán',
            image: 'https://randomuser.me/api/portraits/women/44.jpg',
            text: 'Đội ngũ y bác sĩ rất chuyên nghiệp và tận tình. Cơ sở vật chất hiện đại, sạch sẽ. Tôi đặc biệt ấn tượng với hệ thống đặt lịch trực tuyến, rất dễ sử dụng và tiện lợi.'
          },
          {
            name: 'Lê Văn C',
            role: 'Kỹ sư',
            image: 'https://randomuser.me/api/portraits/men/62.jpg',
            text: 'Tôi đã khám tại nhiều nơi nhưng MediCare là nơi tôi tin tưởng nhất. Bác sĩ giải thích rất chi tiết về tình trạng bệnh và phương pháp điều trị. Hệ thống đặt lịch trực tuyến rất tiện lợi.'
          }
        ],
        faqs: [
          {
            question: 'Làm thế nào để đặt lịch khám bệnh trực tuyến?',
            answer: 'Bạn có thể đặt lịch khám bệnh trực tuyến bằng cách truy cập vào trang web của chúng tôi, chọn chuyên khoa và bác sĩ, sau đó chọn ngày giờ phù hợp và điền thông tin cá nhân. Hoặc bạn có thể tải ứng dụng MediCare trên điện thoại để đặt lịch dễ dàng hơn.',
            isOpen: true
          },
          {
            question: 'Tôi có thể hủy hoặc thay đổi lịch khám không?',
            answer: 'Có, bạn có thể hủy hoặc thay đổi lịch khám trước 24 giờ so với thời gian đã đặt. Bạn có thể thực hiện việc này thông qua tài khoản của mình trên trang web hoặc ứng dụng, hoặc gọi điện trực tiếp đến số hotline của chúng tôi.',
            isOpen: false
          },
          {
            question: 'Tôi cần mang theo những gì khi đến khám?',
            answer: 'Bạn cần mang theo CMND/CCCD, thẻ bảo hiểm y tế (nếu có), và các kết quả xét nghiệm, chẩn đoán trước đây nếu có liên quan đến tình trạng bệnh hiện tại. Nếu bạn đã đặt lịch trực tuyến, hãy đến trước giờ hẹn 15 phút để hoàn tất thủ tục đăng ký.',
            isOpen: false
          },
          {
            question: 'Các phương thức thanh toán được chấp nhận?',
            answer: 'Chúng tôi chấp nhận nhiều phương thức thanh toán khác nhau bao gồm tiền mặt, thẻ tín dụng/ghi nợ, chuyển khoản ngân hàng, và các ví điện tử như MoMo, ZaloPay, VNPay. Đối với bảo hiểm y tế, vui lòng mang theo thẻ bảo hiểm khi đến khám.',
            isOpen: false
          },
          {
            question: 'Làm thế nào để xem lại kết quả khám và đơn thuốc?',
            answer: 'Sau khi khám, kết quả và đơn thuốc sẽ được cập nhật vào hồ sơ bệnh án điện tử của bạn. Bạn có thể xem lại thông tin này bằng cách đăng nhập vào tài khoản của mình trên trang web hoặc ứng dụng MediCare. Ngoài ra, bạn cũng sẽ nhận được bản cứng khi khám tại phòng khám.',
            isOpen: false
          }
        ]
      };
    },

    async created() {
        await this.fetchDepartments();
        await this.fetchDoctors();
        await this.fetchTimeSlots();
    },

    methods: {
      async fetchDepartments() {
        try {
          const response = await axios.get('/api/departments');
          this.departments = response.data;
        } catch (error) {
          console.error('Lỗi khi lấy danh sách chuyên khoa:', error);
        }
      },

      async fetchDoctors() {
        try {
            const response = await axios.get('/api/doctors');
            this.doctors = response.data.map(doctor => ({
                id: doctor.id,
                name: doctor.ho_ten,
                departmentId: doctor.id_chuyen_khoa,
                specialization: doctor.chuyen_khoa,
                image: doctor.avatar_url || 'https://img.freepik.com/free-photo/doctor-with-his-arms-crossed-white-background_1368-5790.jpg',
                reviewCount: 0,
                // description: doctor.description || 'Thông tin chưa có'
                description: 'Bác sĩ ' + doctor.ten_chuyen_khoa
            }));
        } catch (error) {
            console.error('Lỗi khi lấy danh sách bác sĩ:', error);
        }
    },

      async fetchTimeSlots(doctor, date) {
        if (!doctor || !date) return;

        try {
          const response = await axios.get(`/api/available-times/${doctor}/${date}`);
          this.timeSlots = response.data.length > 0 ? response.data : this.fixedTimeSlots();
        } catch (error) {
          console.error('Lỗi khi tải khung giờ:', error);
          this.timeSlots = this.fixedTimeSlots();
        }
      },

      fixedTimeSlots() {
        return [
          { value: '08:00', label: '8:00 AM' },
          { value: '09:00', label: '9:00 AM' },
          { value: '10:00', label: '10:00 AM' },
          { value: '11:00', label: '11:00 AM' },
          { value: '13:00', label: '1:00 PM' },
          { value: '14:00', label: '2:00 PM' },
          { value: '15:00', label: '3:00 PM' },
          { value: '16:00', label: '4:00 PM' },
        ];
      },

      async submitAppointment() {
        if (!this.appointmentForm.fullName || !this.appointmentForm.phone || !this.appointmentForm.email) {
          alert('Vui lòng điền đầy đủ thông tin!');
          return;
        }

        try {
          const response = await axios.post('/api/appointments', this.appointmentForm);
          alert('Đặt lịch thành công! Mã lịch hẹn: ' + response.data.id);
          this.appointmentForm = { fullName: '', phone: '', email: '', dob: '', department: '', doctor: '', appointmentDate: '', appointmentTime: [], reason: '' };
        } catch (error) {
          console.error('Lỗi khi đặt lịch:', error);
          alert('Có lỗi xảy ra. Vui lòng thử lại.');
        }
      }
    },

    computed: {
      filteredDoctors() {
        return this.selectedDepartment === 0 ? this.doctors : this.doctors.filter(doctor => doctor.departmentId === this.selectedDepartment);
      },

      minDate() {
        return new Date().toISOString().split('T')[0];
      }
    }
  };
</script>

