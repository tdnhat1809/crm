@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Dashboard header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold font-heading text-slate-900">Dashboard Tổng Quan</h1>
            <p class="text-xs text-slate-500 mt-1">Chào mừng quay trở lại, Alexander. Dưới đây là phân tích hoạt động CRM hôm nay.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('finance.balance_sheet') }}" class="px-4 py-2 bg-white border border-slate-200 text-xs text-slate-700 rounded-lg hover:bg-slate-50 transition-colors shadow-sm">
                <i class="fas fa-wallet mr-1.5 text-slate-500"></i>Kết toán tháng
            </a>
            <a href="{{ route('logistics.arranges.index') }}" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-xs text-white font-semibold rounded-lg transition-colors shadow-sm">
                <i class="fas fa-plus mr-1.5"></i>Lên lịch xếp lô
            </a>
        </div>
    </div>

    <!-- Core metric cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <!-- Revenue Card -->
        <div class="glass-card p-6 flex flex-col justify-between h-36">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Doanh thu (Tháng này)</span>
                <span class="p-2 bg-emerald-50 rounded-lg text-emerald-600"><i class="fas fa-arrow-up text-xs"></i></span>
            </div>
            <div class="mt-2">
                <h3 class="text-2xl font-bold text-slate-900">452,000,000 đ</h3>
                <p class="text-[10px] text-slate-500 mt-1"><span class="text-emerald-600 font-semibold">+12.5%</span> so với tháng trước</p>
            </div>
        </div>

        <!-- Expenses Card -->
        <div class="glass-card p-6 flex flex-col justify-between h-36">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Chi phí (Tháng này)</span>
                <span class="p-2 bg-rose-50 rounded-lg text-rose-600"><i class="fas fa-arrow-down text-xs"></i></span>
            </div>
            <div class="mt-2">
                <h3 class="text-2xl font-bold text-slate-900">128,450,000 đ</h3>
                <p class="text-[10px] text-slate-500 mt-1"><span class="text-emerald-600 font-semibold">-4.8%</span> tiết kiệm được</p>
            </div>
        </div>

        <!-- Payroll Card -->
        <div class="glass-card p-6 flex flex-col justify-between h-36">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Bảng lương nhân sự</span>
                <span class="p-2 bg-blue-50 rounded-lg text-blue-600"><i class="fas fa-users text-xs"></i></span>
            </div>
            <div class="mt-2">
                <h3 class="text-2xl font-bold text-slate-900">82,100,000 đ</h3>
                <p class="text-[10px] text-slate-500 mt-1">Đã chốt lương cho 12 nhân sự</p>
            </div>
        </div>

        <!-- ATM Cash reserves -->
        <div class="glass-card p-6 flex flex-col justify-between h-36">
            <div class="flex justify-between items-start">
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Số dư quỹ ATM</span>
                <span class="p-2 bg-sky-50 rounded-lg text-sky-600"><i class="fas fa-university text-xs"></i></span>
            </div>
            <div class="mt-2">
                <h3 class="text-2xl font-bold text-slate-900">1,248,300,000 đ</h3>
                <p class="text-[10px] text-emerald-600 mt-1 font-medium"><i class="fas fa-check-circle mr-1"></i>Dòng tiền khỏe mạnh</p>
            </div>
        </div>

    </div>

    <!-- Bento Grid section -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
        
        <!-- Chart.js widget -->
        <div class="glass-panel lg:col-span-2 p-6 flex flex-col">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-base font-bold text-slate-900">Dòng tiền Thu & Chi</h2>
                <select class="bg-slate-50 border border-slate-200 rounded-lg px-2.5 py-1 text-xs text-slate-700 focus:outline-none">
                    <option value="2026">Năm 2026</option>
                </select>
            </div>
            <div class="flex-grow flex items-center justify-center min-h-[250px]">
                <canvas id="cashflowChart"></canvas>
            </div>
        </div>

        <!-- Logistics status & Arranges -->
        <div class="glass-panel p-6 flex flex-col">
            <h2 class="text-base font-bold text-slate-900 mb-4">Lịch trình xếp lô & Đơn hàng</h2>
            <div class="flex flex-col gap-4">
                
                <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-100 rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                        <div>
                            <p class="text-xs font-semibold text-slate-900">Xếp lô Kho Đông</p>
                            <p class="text-[10px] text-slate-500">Hôm nay - Xe tải 8 tấn</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-semibold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Hoàn thành</span>
                </div>

                <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-100 rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 bg-sky-500 rounded-full"></span>
                        <div>
                            <p class="text-xs font-semibold text-slate-900">Đơn hàng #8843</p>
                            <p class="text-[10px] text-slate-500">Khách hàng: Công ty An Bình</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-semibold text-sky-600 bg-sky-50 px-2 py-0.5 rounded">Đang xếp</span>
                </div>

                <div class="flex items-center justify-between p-3.5 bg-slate-50 border border-slate-100 rounded-lg">
                    <div class="flex items-center gap-3">
                        <span class="w-2 h-2 bg-rose-500 rounded-full"></span>
                        <div>
                            <p class="text-xs font-semibold text-slate-900">Vận chuyển Lô Hạt Điều</p>
                            <p class="text-[10px] text-slate-500">Trễ chuyến do thời tiết</p>
                        </div>
                    </div>
                    <span class="text-[10px] font-semibold text-rose-600 bg-rose-50 px-2 py-0.5 rounded">Delay</span>
                </div>

            </div>
            <a href="{{ route('logistics.arranges.index') }}" class="text-xs text-center text-slate-800 hover:text-slate-900 font-medium mt-6">Xem tất cả lịch xếp lô <i class="fas fa-arrow-right ml-1"></i></a>
        </div>

    </div>

    <!-- Sales & HCNS modules -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- Inventory levels -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-4">Mức tồn kho & Sản phẩm bán</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="text-slate-500 uppercase tracking-wider border-b border-slate-100">
                                <th class="pb-3 font-semibold">Tên sản phẩm</th>
                                <th class="pb-3 font-semibold text-right">Nhập</th>
                                <th class="pb-3 font-semibold text-right">Xuất</th>
                                <th class="pb-3 font-semibold text-right">Giá</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-800">
                            <tr>
                                <td class="py-3 font-medium text-slate-900">Hạt điều rang muối</td>
                                <td class="py-3 text-right">12,000 kg</td>
                                <td class="py-3 text-right text-rose-600">-8.5k</td>
                                <td class="py-3 text-right font-semibold text-slate-900">140k</td>
                            </tr>
                            <tr>
                                <td class="py-3 font-medium text-slate-900">Hạt macca tách vỏ</td>
                                <td class="py-3 text-right">6,500 kg</td>
                                <td class="py-3 text-right text-rose-600">-3.2k</td>
                                <td class="py-3 text-right font-semibold text-slate-900">280k</td>
                            </tr>
                            <tr>
                                <td class="py-3 font-medium text-slate-900">Hạt hạnh nhân bơ</td>
                                <td class="py-3 text-right">8,000 kg</td>
                                <td class="py-3 text-right text-rose-600">-7.1k</td>
                                <td class="py-3 text-right font-semibold text-slate-900">210k</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('sales.products.index') }}" class="text-xs text-slate-800 font-medium hover:underline">Chi tiết kho <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
        </div>

        <!-- 3D Globe Card (Spline) -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-2">Trung tâm Vận đơn 3D</h2>
                <p class="text-[10px] text-slate-500">Mô hình 3D tương tác Spline Immersive Site.</p>
                <div class="w-full h-44 relative overflow-hidden rounded-lg mt-3 bg-slate-50 border border-slate-100">
                    <spline-viewer url="https://prod.spline.design/pNqs-v91pNfKhwnX/scene.splinecode" loading-anim="true"></spline-viewer>
                </div>
            </div>
            <div class="text-center mt-3">
                <span class="text-[10px] text-slate-500"><i class="fas fa-mouse mr-1"></i> Nhấp kéo chuột để xoay & tương tác 3D Spline</span>
            </div>
        </div>

        <!-- HR & Recruitments status -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900 mb-4">Tuyển dụng active</h2>
                <div class="flex flex-col gap-4">
                    <div>
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span class="font-medium text-slate-700">Vận hành Kho (5 ng)</span>
                            <span class="text-slate-900 font-semibold">80%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-slate-900 h-full rounded-full" style="width: 80%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span class="font-medium text-slate-700">Sales Logistics (3 ng)</span>
                            <span class="text-slate-900 font-semibold">33%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-slate-900 h-full rounded-full" style="width: 33%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="flex justify-between text-xs text-slate-500 mb-1">
                            <span class="font-medium text-slate-700">Kế toán (1 ng)</span>
                            <span class="text-slate-900 font-semibold">0%</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden">
                            <div class="bg-slate-200 h-full rounded-full" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-6">
                <a href="{{ route('hr.recruitments.index') }}" class="text-xs text-slate-800 font-medium hover:underline">Xem chiến dịch <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script type="module" src="https://unpkg.com/@splinetool/viewer/build/spline-viewer.js"></script>
<script>
    // Draw Cashflow flow
    const ctx = document.getElementById('cashflowChart').getContext('2d');
    const cashflowChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7'],
            datasets: [
                {
                    label: 'Thu nhập',
                    data: [320, 290, 410, 390, 480, 452, 490],
                    borderColor: '#16a34a',
                    backgroundColor: 'rgba(22, 163, 74, 0.02)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.15
                },
                {
                    label: 'Chi phí',
                    data: [150, 180, 210, 160, 240, 128, 140],
                    borderColor: '#dc2626',
                    backgroundColor: 'rgba(220, 38, 38, 0.02)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.15
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    labels: {
                        color: '#475569',
                        font: {
                            family: 'Inter',
                            size: 11
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.03)'
                    },
                    ticks: {
                        color: '#475569'
                    }
                },
                y: {
                    grid: {
                        color: 'rgba(0, 0, 0, 0.03)'
                    },
                    ticks: {
                        color: '#475569',
                        callback: function(value) {
                            return value + 'M';
                        }
                    }
                }
            }
        }
    });
</script>
@endpush

@include('layouts/parts/footer')
