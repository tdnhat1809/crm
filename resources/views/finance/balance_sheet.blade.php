@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Bảng kết toán tài chính</h1>
            <p class="text-sm text-secondary mt-1">Kết quả kinh doanh, quỹ ngân hàng và doanh thu thu chi tổng hợp.</p>
        </div>
        <form method="GET" action="{{ route('finance.balance_sheet') }}" class="flex items-center gap-3">
            <select name="month" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:border-[#00e5ff] focus:outline-none">
                @for ($m = 1; $m <= 12; $m++)
                    <option value="{{ sprintf('%02d', $m) }}" {{ $month == sprintf('%02d', $m) ? 'selected' : '' }} class="bg-[#141823]">Tháng {{ $m }}</option>
                @endfor
            </select>
            <select name="year" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:border-[#00e5ff] focus:outline-none">
                @for ($y = 2025; $y <= 2030; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }} class="bg-[#141823]">Năm {{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Lọc</button>
        </form>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="glass-card p-6 flex flex-col justify-between h-32">
            <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Doanh thu thu vào</span>
            <h3 class="text-2xl font-bold text-[#39ff14]">+{{ number_format($revenues) }} đ</h3>
        </div>

        <div class="glass-card p-6 flex flex-col justify-between h-32">
            <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Tổng các khoản chi</span>
            <h3 class="text-2xl font-bold text-[#ff3b30]">-{{ number_format(abs($expenses)) }} đ</h3>
        </div>

        <div class="glass-card p-6 flex flex-col justify-between h-32">
            <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Tổng lương chi trả</span>
            <h3 class="text-2xl font-bold text-[#ff3b30]">-{{ number_format(abs($payroll)) }} đ</h3>
        </div>

        <div class="glass-card p-6 flex flex-col justify-between h-32">
            <span class="text-xs font-semibold text-secondary uppercase tracking-wider">Dòng tiền thuần (Net)</span>
            <h3 class="text-2xl font-bold {{ $net_cashflow >= 0 ? 'text-[#39ff14]' : 'text-[#ff3b30]' }}">
                {{ $net_cashflow >= 0 ? '+' : '' }}{{ number_format($net_cashflow) }} đ
            </h3>
        </div>

    </div>

    <!-- Summary panels -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <div class="glass-panel p-6">
            <h2 class="text-lg font-bold text-white mb-4">Chi tiết các ví / Tài khoản quỹ</h2>
            <div class="flex flex-col gap-4">
                <div class="p-4 bg-white/5 rounded-lg border border-white/5 flex justify-between items-center">
                    <div>
                        <p class="text-sm font-semibold text-white">Tổng số dư quỹ ATM hiện tại</p>
                        <p class="text-xs text-secondary mt-1">Tính theo tất cả tài khoản ngân hàng active</p>
                    </div>
                    <span class="text-lg font-bold text-[#00e5ff]">{{ number_format($bank_balances) }} đ</span>
                </div>
                <div class="p-4 bg-white/5 rounded-lg border border-white/5">
                    <p class="text-sm font-semibold text-white">Kết toán nhanh tháng {{ $month }}/{{ $year }}</p>
                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <span class="text-xs text-secondary">Tổng thu + lương:</span>
                            <p class="text-sm font-bold text-[#39ff14]">+{{ number_format($revenues) }} đ</p>
                        </div>
                        <div>
                            <span class="text-xs text-secondary">Tổng chi:</span>
                            <p class="text-sm font-bold text-[#ff3b30]">-{{ number_format(abs($expenses + $payroll)) }} đ</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-panel p-6 flex flex-col justify-center items-center text-center">
            <div class="p-4 rounded-full bg-[#00e5ff]/10 text-[#00e5ff] text-3xl mb-4 pulse-glow-blue">
                <i class="fas fa-chart-pie"></i>
            </div>
            <h3 class="text-lg font-bold text-white">Báo cáo cân đối chi tiêu</h3>
            <p class="text-xs text-secondary mt-2 max-w-sm">Tỷ trọng chi tiêu và dòng tiền được tối ưu hóa tự động dựa trên số liệu thực tế từ nhật ký giao dịch và chấm công chấm lương.</p>
        </div>

    </div>
</div>

@include('layouts/parts/footer')
