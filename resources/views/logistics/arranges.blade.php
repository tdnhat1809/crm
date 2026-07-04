@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Lịch trình Xếp lô</h1>
            <p class="text-sm text-secondary mt-1">Lên kế hoạch vận chuyển, phân công nhân viên, quản lý lộ trình và kết quả bốc xếp.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Tạo xếp lô mới
        </button>
    </div>

    <!-- Main Table Container -->
    <div class="glass-panel p-6">
        <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-white/5">
            <select id="f_result" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-secondary focus:border-[#00e5ff] focus:outline-none min-w-[150px]">
                <option value="" class="bg-[#141823]">Lọc kết quả</option>
                <option value="0" class="bg-[#141823]">Chưa bốc</option>
                <option value="1" class="bg-[#141823]">Hoàn thành</option>
                <option value="2" class="bg-[#141823]">Thất bại (Fail)</option>
            </select>
            <button id="btn-clear" class="px-3.5 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Xóa lọc</button>
        </div>

        <div class="table-responsive">
            <table id="arranges-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Ngày</th>
                        <th>Tên xếp lô</th>
                        <th>Khách hàng</th>
                        <th>SĐT Khách</th>
                        <th>Địa chỉ</th>
                        <th>Sales</th>
                        <th>Người bốc</th>
                        <th>Kết quả</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Slide Drawer Form -->
<div id="arrange-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Thêm lịch xếp lô</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="arrange-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="arrange-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày thực hiện</label>
            <input type="date" id="day" name="day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên xếp lô / Lộ trình</label>
            <input type="text" id="name_arrange" name="name_arrange" class="premium-input text-sm" placeholder="VD: Lô Hạt Điều Kho Quận 9" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên khách hàng</label>
            <input type="text" id="name_customer" name="name_customer" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số điện thoại khách</label>
            <input type="text" id="phone_customer" name="phone_customer" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Địa chỉ giao hàng</label>
            <input type="text" id="address" name="address" class="premium-input text-sm" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Nhân viên Sales</label>
                <select id="sale_user_id" name="sale_user_id" class="premium-input text-sm">
                    <option value="" class="bg-[#141823]">Chọn Sales</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người bốc chính</label>
                <select id="user_id" name="user_id" class="premium-input text-sm">
                    <option value="" class="bg-[#141823]">Chọn nhân viên</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Bộ phận</label>
                <select id="part_id" name="part_id" class="premium-input text-sm">
                    <option value="" class="bg-[#141823]">Chọn bộ phận</option>
                    @foreach($parts as $p)
                        <option value="{{ $p->id }}" class="bg-[#141823]">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Đội nhóm</label>
                <select id="team_id" name="team_id" class="premium-input text-sm">
                    <option value="" class="bg-[#141823]">Chọn đội nhóm</option>
                    @foreach($teams as $t)
                        <option value="{{ $t->id }}" class="bg-[#141823]">{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người hỗ trợ phụ bốc</label>
            <select id="support_user_id" name="support_user_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn người hỗ trợ</option>
                @foreach($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Phân loại xếp lô</label>
                <select id="type_arrange" name="type_arrange" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Giao lô mới</option>
                    <option value="1" class="bg-[#141823]">Giao lô cũ</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Kết quả thực tế</label>
                <select id="result" name="result" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Chưa bốc</option>
                    <option value="1" class="bg-[#141823]">Hoàn thành</option>
                    <option value="2" class="bg-[#141823]">Thất bại (Fail)</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Lý do thất bại (Nếu có)</label>
            <input type="text" id="reason_fail" name="reason_fail" class="premium-input text-sm">
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tổng sản lượng/Số lượng xếp</label>
            <input type="number" id="total_arrange" name="total_arrange" class="premium-input text-sm" placeholder="Số bao / số kg" min="0">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu kế hoạch</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#arranges-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('logistics.arranges.data') }}",
                data: function(d) {
                    d.result = $('#f_result').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'day', name: 'day' },
                { data: 'name_arrange', name: 'name_arrange' },
                { data: 'name_customer', name: 'name_customer' },
                { data: 'phone_customer', name: 'phone_customer' },
                { data: 'address', name: 'address' },
                { data: 'sale_name', name: 'sale_name' },
                { data: 'executor_name', name: 'executor_name' },
                { data: 'result', name: 'result' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#f_result').change(function() {
            table.ajax.reload();
        });

        $('#btn-clear').click(function() {
            $('#f_result').val('');
            table.ajax.reload();
        });

        // Drawer Controls
        $('#btn-create').click(function() {
            $('#drawer-title').text('Tạo kế hoạch xếp lô mới');
            $('#arrange-form')[0].reset();
            $('#arrange-id').val('');
            $('#arrange-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#arrange-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa xếp lô');
            $('#arrange-id').val(id);
            $('#day').val($(this).data('day') ? $(this).data('day').split(' ')[0] : '');
            $('#name_arrange').val($(this).data('name-arrange'));
            $('#name_customer').val($(this).data('name-customer'));
            $('#phone_customer').val($(this).data('phone-customer'));
            $('#address').val($(this).data('address'));
            $('#sale_user_id').val($(this).data('sale-id'));
            $('#part_id').val($(this).data('part-id'));
            $('#team_id').val($(this).data('team-id'));
            $('#user_id').val($(this).data('user-id'));
            $('#support_user_id').val($(this).data('support-id'));
            $('#type_arrange').val($(this).data('type-arrange'));
            $('#result').val($(this).data('result'));
            $('#reason_fail').val($(this).data('reason-fail'));
            $('#total_arrange').val($(this).data('total-arrange'));

            $('#arrange-drawer').removeClass('translate-x-full');
        });

        $('#arrange-form').submit(function(e) {
            e.preventDefault();
            var id = $('#arrange-id').val();
            var url = id ? '/logistics/arranges/update/' + id : "{{ route('logistics.arranges.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#arrange-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                text: "Xóa xếp lô này sẽ giải phóng phân công nhân viên liên quan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/logistics/arranges/destroy/' + id,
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
