@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Chấm công & Tăng ca</h1>
            <p class="text-sm text-secondary mt-1">Đăng ký số công nhật và số giờ tăng ca của nhân sự theo tháng.</p>
        </div>
        <form method="GET" action="{{ route('hr.timesheets.index') }}" class="flex items-center gap-3">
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

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="timesheets-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên nhân viên</th>
                        <th>Email</th>
                        <th>Tổng số công nhật (Tháng này)</th>
                        <th>Tổng giờ tăng ca (Tháng này)</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form for logging attendance -->
<div id="timesheet-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Chấm công ngày</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="timesheet-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="user_id" name="user_id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên nhân viên</label>
            <input type="text" id="employee-name" class="premium-input text-sm bg-white/5" disabled>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày chấm công</label>
            <input type="date" id="day" name="day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số công nhật</label>
            <select id="number" name="number" class="premium-input text-sm" required>
                <option value="1" class="bg-[#141823]">1.0 công (Làm cả ngày)</option>
                <option value="0.5" class="bg-[#141823]">0.5 công (Nửa ngày)</option>
                <option value="0" class="bg-[#141823]">0.0 công (Nghỉ việc)</option>
            </select>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số giờ tăng ca (OT)</label>
            <input type="number" id="hour" name="hour" class="premium-input text-sm" placeholder="VD: 2.5" step="0.5" min="0" required>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu ngày công</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#timesheets-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('hr.timesheets.data') }}",
                data: function(d) {
                    d.month = "{{ $month }}";
                    d.year = "{{ $year }}";
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'total_days', name: 'total_days', render: function(data) {
                    return '<span class="font-bold text-[#39ff14]">' + data + ' công</span>';
                }},
                { data: 'total_ot_hours', name: 'total_ot_hours', render: function(data) {
                    return '<span class="font-bold text-[#00e5ff]">' + data + ' giờ</span>';
                }},
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#timesheet-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-log', function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var month = $(this).data('month');
            var year = $(this).data('year');

            $('#user_id').val(id);
            $('#employee-name').val(name);
            $('#hour').val(0);
            $('#number').val(1);
            
            // Set default date to today or a matching day within current month
            var today = new Date();
            var dayString = today.toISOString().split('0T')[0];
            $('#day').val(dayString);

            $('#timesheet-drawer').removeClass('translate-x-full');
        });

        $('#timesheet-form').submit(function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('hr.timesheets.store') }}",
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#timesheet-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });
    });
</script>
@endpush

@include('layouts/parts/footer')
