@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Bảng tính lương nhân sự</h1>
            <p class="text-sm text-secondary mt-1">Lương tháng kết xuất từ cơ chế lương cơ bản và bảng chấm công thực tế.</p>
        </div>
        <form method="GET" action="{{ route('finance.payroll') }}" class="flex items-center gap-3">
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
            <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Tính toán</button>
        </form>
    </div>

    <!-- Payroll Table Card -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table class="w-full text-left text-xs premium-table">
                <thead>
                    <tr class="text-secondary uppercase tracking-wider">
                        <th>Nhân viên</th>
                        <th class="text-right">Lương cơ bản</th>
                        <th class="text-right">Ngày công</th>
                        <th class="text-right">Lương công nhật</th>
                        <th class="text-right">Tăng ca (H)</th>
                        <th class="text-right">Lương tăng ca</th>
                        <th class="text-right">Phụ cấp</th>
                        <th class="text-right">Khấu trừ</th>
                        <th class="text-right">Thực nhận</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5 text-white">
                    @forelse ($payroll as $item)
                        @if($item)
                        <tr>
                            <td class="py-4">
                                <p class="font-semibold text-sm">{{ $item['name'] }}</p>
                                <p class="text-[10px] text-secondary mt-0.5">{{ $item['email'] }}</p>
                            </td>
                            <td class="text-right py-4">{{ number_format($item['base_salary']) }} đ</td>
                            <td class="text-right py-4 font-semibold text-[#00e5ff]">{{ $item['total_days'] }} ngày</td>
                            <td class="text-right py-4">{{ number_format($item['base_pay']) }} đ</td>
                            <td class="text-right py-4 font-semibold text-[#00e5ff]">{{ $item['total_ot_hours'] }} giờ</td>
                            <td class="text-right py-4">{{ number_format($item['ot_pay']) }} đ</td>
                            <td class="text-right py-4 text-[#39ff14]">+{{ number_format($item['allowances']) }} đ</td>
                            <td class="text-right py-4 text-[#ff3b30]">-{{ number_format($item['deductions']) }} đ</td>
                            <td class="text-right py-4 font-bold text-[#39ff14] text-sm">{{ number_format($item['net_pay']) }} đ</td>
                        </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-6 text-secondary">Không tìm thấy dữ liệu chấm công cho tháng này.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@include('layouts/parts/footer')
