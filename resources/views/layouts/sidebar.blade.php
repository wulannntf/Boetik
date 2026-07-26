<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" width="200px" id="accordionSidebar">
<div class="d-flex justify-content-center mt-3">
<img src="{{ asset('images/logo.jpg')}}" width="200" height="200" alt="logo">
</div>
  <!-- Sidebar - Brand -->
  <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
    <div class="sidebar-brand-icon rotate-n-15">
      <i class="fas fa-laugh-wink"></i>
    </div>
    <div class="sidebar-brand-text mx-3">Boetik</div>
  </a>

  <!-- Divider -->
  <hr class="sidebar-divider my-0">

  <!-- Nav Item - Dashboard -->
  <li class="nav-item">
    <a class="nav-link" href="{{ route('dashboard') }}">
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span>Home</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="{{ route('produks') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Produk</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="{{ route('pelanggans') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Pelanggan</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="{{ route('penjualans') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Penjualan</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="{{ route('pembayarans') }}">
      <i class="fas fa-fw fa-table"></i>
      <span>Pembayaran</span></a>
  </li>
  <li class="nav-item">
    <a class="nav-link" href="{{ route('logout') }}">
      <i class="fas fa-sign-out-alt"></i>
      <span>Logout</span></a>
  </li>

  <!-- Divider -->
  <hr class="sidebar-divider d-none d-md-block">

  <!-- Sidebar Toggler (Sidebar) -->
  <div class="text-center d-none d-md-inline">
    <button class="rounded-circle border-0" id="sidebarToggle"></button>
  </div>
</ul>
