<!-- Sidebar Container -->
<aside id="sidebar-container" class="fixed top-0 bottom-0 left-0 z-30 w-[250px] border-r border-slate-200 bg-white overflow-y-auto transition-transform duration-300 md:translate-x-0 -translate-x-full">
  <!-- Brand Info -->
  <div class="h-16 flex items-center justify-between px-6 border-b border-slate-200">
    <a href="/" class="flex items-center gap-2">
      <i class="fas fa-cubes text-slate-800 text-xl"></i>
      <span class="font-bold text-slate-900 text-base tracking-wider font-heading">Nhat CRM</span>
    </a>
    <button id="sidebar-close" class="text-slate-400 hover:text-slate-900 md:hidden">
      <i class="fas fa-times"></i>
    </button>
  </div>

  <!-- Navigation List -->
  <nav class="p-4 mt-2">
    <ul class="flex flex-col gap-2">
      
      <!-- Dashboard Link -->
      <li>
        <a href="/" class="flex items-center gap-3 px-4 py-3 rounded-lg text-sm transition-all duration-200 {{ request()->is('/') || request()->is('dashboard') ? 'bg-slate-100 text-slate-900 font-semibold border-l-4 border-slate-800' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
          <i class="fas fa-chart-line text-lg w-5"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Configuration Group -->
      <li class="mt-4">
        <p class="px-4 text-[10px] uppercase font-bold tracking-wider text-slate-400">Cấu hình & Tài khoản</p>
        <ul class="mt-2 flex flex-col gap-1">
          <li>
            <a href="{{ route('config.salary_mechanisms.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('config.salary_mechanisms.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-coins w-4"></i>
              <span>Cơ chế lương</span>
            </a>
          </li>
          <li>
            <a href="{{ route('config.type_accounts.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('config.type_accounts.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-sliders-h w-4"></i>
              <span>Loại tài khoản & Phòng</span>
            </a>
          </li>
          <li>
            <a href="{{ route('users.list') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('users.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-users-cog w-4"></i>
              <span>Danh sách nhân sự</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- Finance Group -->
      <li class="mt-4">
        <p class="px-4 text-[10px] uppercase font-bold tracking-wider text-slate-400">Tài chính</p>
        <ul class="mt-2 flex flex-col gap-1">
          <li>
            <a href="{{ route('finance.balance_sheet') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('finance.balance_sheet') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-wallet w-4"></i>
              <span>Bảng kết toán</span>
            </a>
          </li>
          <li>
            <a href="{{ route('finance.payroll') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('finance.payroll') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-calculator w-4"></i>
              <span>Bảng lương</span>
            </a>
          </li>
          <li>
            <a href="{{ route('finance.expenses.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('finance.expenses.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-receipt w-4"></i>
              <span>Thu & Chi tiêu</span>
            </a>
          </li>
          <li>
            <a href="{{ route('finance.atms.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('finance.atms.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-university w-4"></i>
              <span>Tài khoản ATM</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- Logistics Group -->
      <li class="mt-4">
        <p class="px-4 text-[10px] uppercase font-bold tracking-wider text-slate-400">Vận đơn & Nhập hàng</p>
        <ul class="mt-2 flex flex-col gap-1">
          <li>
            <a href="{{ route('logistics.arranges.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('logistics.arranges.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-layer-group w-4"></i>
              <span>Xếp lô</span>
            </a>
          </li>
          <li>
            <a href="{{ route('logistics.shipments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('logistics.shipments.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-truck-loading w-4"></i>
              <span>Quản lý đơn hàng</span>
            </a>
          </li>
          <li>
            <a href="{{ route('logistics.customers.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('logistics.customers.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-handshake w-4"></i>
              <span>Khách hàng</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- Sales Group -->
      <li class="mt-4">
        <p class="px-4 text-[10px] uppercase font-bold tracking-wider text-slate-400">Bán hàng & Kho bãi</p>
        <ul class="mt-2 flex flex-col gap-1">
          <li>
            <a href="{{ route('sales.sells.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('sales.sells.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-shopping-basket w-4"></i>
              <span>Bán hàng</span>
            </a>
          </li>
          <li>
            <a href="{{ route('sales.sell_products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('sales.sell_products.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-tags w-4"></i>
              <span>Chi tiết bán sản phẩm</span>
            </a>
          </li>
          <li>
            <a href="{{ route('sales.products.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('sales.products.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-box-open w-4"></i>
              <span>Sản phẩm</span>
            </a>
          </li>
          <li>
            <a href="{{ route('sales.storages.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('sales.storages.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-warehouse w-4"></i>
              <span>Tồn kho</span>
            </a>
          </li>
        </ul>
      </li>

      <!-- HR Administration Group -->
      <li class="mt-4">
        <p class="px-4 text-[10px] uppercase font-bold tracking-wider text-slate-400">HCNS</p>
        <ul class="mt-2 flex flex-col gap-1">
          <li>
            <a href="{{ route('hr.timesheets.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('hr.timesheets.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-user-check w-4"></i>
              <span>Chấm công</span>
            </a>
          </li>
          <li>
            <a href="{{ route('hr.recruitments.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('hr.recruitments.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-user-plus w-4"></i>
              <span>Tuyển dụng</span>
            </a>
          </li>
          <li>
            <a href="{{ route('hr.candidates.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('hr.candidates.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-user-friends w-4"></i>
              <span>Ứng viên</span>
            </a>
          </li>
          <li>
            <a href="{{ route('hr.facilities.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs transition-colors {{ request()->routeIs('hr.facilities.*') ? 'bg-slate-50 text-slate-900 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-50' }}">
              <i class="fas fa-building w-4"></i>
              <span>Cơ sở vật chất</span>
            </a>
          </li>
        </ul>
      </li>

    </ul>
  </nav>
</aside>