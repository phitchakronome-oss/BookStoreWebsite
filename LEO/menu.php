<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar navbar-expand-lg navbar-light custom-navbar shadow sticky-top">
  <div class="container">
    <!-- Logo -->
    <a class="navbar-brand fw-bold fs-1 d-flex align-items-center" href="show_product.php">
      📚 <span class="brand-text ms-2">Bookshop</span>
    </a>

    <!-- Toggle -->
    <button class="navbar-toggler border-0 shadow-sm" type="button" data-bs-toggle="collapse" 
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" 
            aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <!-- เมนูกลาง -->
      <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fs-4">
        <li class="nav-item">
          <a class="nav-link active fw-semibold menu-link" href="show_product.php">🏠 Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link fw-semibold menu-link" href="All.php">📦 Products</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle fw-semibold menu-link" href="#" role="button" 
             data-bs-toggle="dropdown" aria-expanded="false">
            📑 Categories
          </a>
          <ul class="dropdown-menu shadow-lg border-0 fs-4 p-2 animate-dropdown">
            <li><a class="dropdown-item py-2 rounded-3" href="All.php?cat=นิยาย">นิยาย</a></li>
            <li><a class="dropdown-item py-2 rounded-3" href="All.php?cat=มังงะ">มังงะ</a></li>
            <li><a class="dropdown-item py-2 rounded-3" href="All.php?cat=วิชาการ">วิชาการ</a></li>
            <li><a class="dropdown-item py-2 rounded-3" href="All.php?cat=เรื่องผี">เรื่องผี</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item py-2 rounded-3 fw-semibold" href="All.php">📚 ดูทั้งหมด</a></li>
          </ul>
        </li>
      </ul>

      <!-- Search -->
      <form class="d-flex me-3" role="search" method="get" action="All1.php">
        <input class="form-control me-2 rounded-pill px-4 py-3 fs-5 search-input shadow-sm" 
               type="search" name="search" placeholder="🔍 ค้นหาหนังสือ..." aria-label="Search"/>
        <button class="btn btn-search rounded-pill px-4 py-3 fs-5 fw-semibold shadow-sm" type="submit">
          ค้นหา
        </button>
      </form>

      <!-- Login/Profile -->
      <ul class="navbar-nav">
        <?php if(isset($_SESSION['fullname'])) { ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle fw-semibold menu-link profile-btn d-flex align-items-center" href="#" id="profileMenu" role="button" 
              data-bs-toggle="dropdown">
              👤 <span class="ms-1"><?= htmlspecialchars($_SESSION['fullname']) ?></span>
            </a>
            <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 fs-5 p-2 animate-dropdown">
              <a class="dropdown-item py-2 rounded-3" href="order_history.php">📖 ประวัติการสั่งซื้อ</a>
              <a class="dropdown-item py-2 rounded-3" href="contact.php">📞 contact</a>
              <a class="dropdown-item py-2 rounded-3 text-danger fw-semibold" href="logout.php">🚪 ออกจากระบบ</a>
            </div>
          </li>
        <?php } else { ?>
          <li class="nav-item">
            <a class="nav-link fw-semibold menu-link login-btn rounded-pill px-3" href="register.php">👤 เข้าสู่ระบบ</a>
          </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>

<style>
/* 🌈 Navbar พื้นหลัง Gradient */
.custom-navbar {
  background: linear-gradient(90deg, #fff7e6, #ffedd5, #fde68a);
  border-bottom: 2px solid rgba(0,0,0,0.05);
  animation: fadeDown 0.8s ease-in-out;
  backdrop-filter: blur(12px);
}

/* โลโก้ Gradient Text */
.brand-text {
  background: linear-gradient(90deg, #f59e0b, #ef4444, #ec4899);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: pulseLogo 2s infinite;
  font-weight: 700;
}

/* เมนู */
.menu-link {
  position: relative;
  margin: 0 12px;
  color: #374151 !important;
  font-weight: 600;
  transition: all 0.3s ease;
  padding: 8px 15px;
  border-radius: 12px;
}
.menu-link:hover {
  color: #d97706 !important;
  background: rgba(255, 237, 213, 0.8);
  transform: translateY(-3px) scale(1.05);
  box-shadow: 0 4px 12px rgba(0,0,0,0.12);
}
.menu-link::after {
  content: '';
  position: absolute;
  width: 0%;
  height: 3px;
  bottom: 0;
  left: 50%;
  background: linear-gradient(90deg, #f59e0b, #ef4444);
  transition: all 0.3s ease-in-out;
  transform: translateX(-50%);
  border-radius: 4px;
}
.menu-link:hover::after {
  width: 70%;
}

/* Search Box */
.search-input {
  min-width: 260px;
  border: 2px solid #f59e0b;
  background: #fff;
  transition: all 0.3s;
}
.search-input:focus {
  border-color: #ef4444;
  box-shadow: 0 0 14px rgba(239,68,68,0.4);
  transform: scale(1.03);
}
.btn-search {
  border: none;
  color: #fff;
  background: linear-gradient(90deg, #f59e0b, #ef4444);
  transition: all 0.3s;
}
.btn-search:hover {
  background: linear-gradient(90deg, #ef4444, #ec4899);
  transform: translateY(-2px) scale(1.05);
  box-shadow: 0 4px 15px rgba(239,68,68,0.5);
}

/* Dropdown */
.dropdown-menu {
  border-radius: 14px;
  background: #fffaf0;
  transform-origin: top;
}
.animate-dropdown {
  animation: dropdownFade 0.25s ease-in-out;
}
.dropdown-item:hover {
  background: #fef3c7;
  color: #d97706;
  padding-left: 20px;
  transition: all 0.25s;
}

/* Animation */
@keyframes fadeDown {
  from { opacity: 0; transform: translateY(-20px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes dropdownFade {
  from { opacity: 0; transform: scaleY(0.9); }
  to { opacity: 1; transform: scaleY(1); }
}
@keyframes pulseLogo {
  0%, 100% { filter: drop-shadow(0 0 2px #f59e0b); }
  50% { filter: drop-shadow(0 0 10px #ef4444); }
}

/* ปุ่ม login/profile */
.login-btn, .profile-btn {
  animation: bounceBtn 2.5s infinite;
}
@keyframes bounceBtn {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-3px); }
}
</style>
