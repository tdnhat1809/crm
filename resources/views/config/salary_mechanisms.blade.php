@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Thiết Lập Cơ Chế Lương</h1>
            <p class="text-sm text-secondary mt-1">Cấu hình chi tiết lương cơ bản, phụ cấp trách nhiệm, hỗ trợ và khấu giữ lại lương nhân sự.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thiết lập lương nhân viên
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="mechanisms-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Nhân viên</th>
                        <th>Lương cơ bản</th>
                        <th>OT Ngày</th>
                        <th>OT Giờ</th>
                        <th>Trách nhiệm</th>
                        <th>Chuyên cần</th>
                        <th>Hỗ trợ</th>
                        <th>Đang giữ lại</th>
                        <th>Cần giữ lại</th>
                        <th>Tháng giữ</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="mech-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Thiết lập cơ chế lương</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="mech-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="mech-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn nhân viên</label>
            <select id="user_id" name="user_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn nhân viên</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }} ({{ $u->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Mức lương cơ bản (VNĐ)</label>
            <input type="number" id="salary" name="salary" class="premium-input text-sm" min="0" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Lương tăng ca Ngày</label>
                <input type="number" id="ot_day" name="ot_day" class="premium-input text-sm" min="0" value="0">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Lương tăng ca Giờ</label>
                <input type="number" id="ot_hours" name="ot_hours" class="premium-input text-sm" min="0" value="0">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Trách nhiệm</label>
                <input type="number" id="responsibility" name="responsibility" class="premium-input text-sm" min="0" value="0">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chuyên cần</label>
                <input type="number" id="enthusiasm" name="enthusiasm" class="premium-input text-sm" min="0" value="0">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Hỗ trợ khác</label>
                <input type="number" id="support" name="support" class="premium-input text-sm" min="0" value="0">
            </div>
        </div>

        <div class="grid grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Đang giữ lại</label>
                <input type="number" id="salary_keep" name="salary_keep" class="premium-input text-sm" min="0" value="0">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Cần giữ lại</label>
                <input type="number" id="salary_need_keep" name="salary_need_keep" class="premium-input text-sm" min="0" value="0">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tháng giữ</label>
                <input type="number" id="month_keep" name="month_keep" class="premium-input text-sm" min="0" max="12" value="0">
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu cơ chế</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#mechanisms-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('config.salary_mechanisms.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'user_name', name: 'user_name' },
                { data: 'salary', name: 'salary' },
                { data: 'ot_day', name: 'ot_day', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'ot_hours', name: 'ot_hours', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'responsibility', name: 'responsibility', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'enthusiasm', name: 'enthusiasm', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'support', name: 'support', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'salary_keep', name: 'salary_keep', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'salary_need_keep', name: 'salary_need_keep', render: function(d){return numberFormat(d)+' đ';} },
                { data: 'month_keep', name: 'month_keep', render: function(d){return d ? 'Tháng '+d : 'Không';} },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        function numberFormat(val) {
            return Number(val).toLocaleString('vi-VN');
        }

        $('#btn-create').click(function() {
            $('#drawer-title').text('Khai báo cơ chế lương');
            $('#mech-form')[0].reset();
            $('#mech-id').val('');
            $('#user_id').prop('disabled', false);
            $('#mech-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#mech-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa cơ chế lương');
            $('#mech-id').val(id);
            $('#user_id').val($(this).data('user-id')).prop('disabled', true);
            $('#salary').val($(this).data('salary'));
            $('#ot_day').val($(this).data('ot-day'));
            $('#ot_hours').val($(this).data('ot-hours'));
            $('#responsibility').val($(this).data('responsibility'));
            $('#enthusiasm').val($(this).data('enthusiasm'));
            $('#support').val($(this).data('support'));
            $('#salary_keep').val($(this).data('salary-keep'));
            $('#salary_need_keep').val($(this).data('salary-need-keep'));
            $('#month_keep').val($(this).data('month-keep'));

            $('#mech-drawer').removeClass('translate-x-full');
        });

        $('#mech-form').submit(function(e) {
            e.preventDefault();
            var id = $('#mech-id').val();
            var url = id ? '/config/salary-mechanisms/update/' + id : "{{ route('config.salary_mechanisms.store') }}";
            var type = id ? 'PUT' : 'POST';

            // Ensure disabled select is included in serialize
            $('#user_id').prop('disabled', false);
            var formData = $(this).serialize();
            if (id) $('#user_id').prop('disabled', true);

            $.ajax({
                url: url,
                type: type,
                data: formData,
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#mech-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa cơ chế lương?',
                text: "Xóa cấu hình này sẽ khiến nhân viên này không thể tính lương tự động!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/config/salary-mechanisms/destroy/' + id,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(res) {
                            Swal.fire('Đã xóa!', res.message, 'success');
                            table.ajax.reload();
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@include('layouts/parts/footer')
