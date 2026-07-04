@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Cơ sở Vật chất & Tài sản</h1>
            <p class="text-sm text-secondary mt-1">Danh mục trang thiết bị, tình trạng tài sản, người thụ hưởng bàn giao và quản lý.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm tài sản/thiết bị
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="facilities-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên thiết bị</th>
                        <th>Số lượng</th>
                        <th>Mô tả</th>
                        <th>Tình trạng</th>
                        <th>Vị trí</th>
                        <th>Người thụ hưởng</th>
                        <th>Người quản lý</th>
                        <th>Ngày bàn giao</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="facility-drawer" class="fixed inset-y-0 right-0 z-50 w-[420px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Trang thiết bị</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="facility-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="facility-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên thiết bị/tài sản</label>
            <input type="text" id="name" name="name" class="premium-input text-sm" placeholder="VD: Laptop Macbook Pro M2" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng</label>
            <input type="number" id="number" name="number" class="premium-input text-sm" min="0" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Mô tả chi tiết</label>
            <input type="text" id="description" name="description" class="premium-input text-sm">
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tình trạng thực tế</label>
            <input type="text" id="status" name="status" class="premium-input text-sm" placeholder="VD: Mới 99%, Hỏng bàn phím..." required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Nơi đặt / Vị trí</label>
            <input type="text" id="position" name="position" class="premium-input text-sm" placeholder="VD: Phòng Hành chính, Kho B" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người thụ hưởng (Cần thiết bị)</label>
            <select id="need_user_id" name="need_user_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn người bàn giao</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người quản lý bàn giao chính</label>
            <select id="manager_user_id" name="manager_user_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn quản lý</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày bàn giao / Mua mới</label>
            <input type="date" id="day" name="day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ghi chú</label>
            <input type="text" id="note" name="note" class="premium-input text-sm">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu tài sản</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#facilities-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('hr.facilities.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'number', name: 'number' },
                { data: 'description', name: 'description' },
                { data: 'status', name: 'status' },
                { data: 'position', name: 'position' },
                { data: 'need_user_name', name: 'need_user_name' },
                { data: 'manager_name', name: 'manager_name' },
                { data: 'day', name: 'day', render: function(data) {
                    return data ? dateFmt(data) : 'N/A';
                }},
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        function dateFmt(isoStr) {
            var date = new Date(isoStr);
            var d = date.getDate();
            var m = date.getMonth() + 1;
            var y = date.getFullYear();
            return (d < 10 ? '0' + d : d) + '-' + (m < 10 ? '0' + m : m) + '-' + y;
        }

        $('#btn-create').click(function() {
            $('#drawer-title').text('Thêm trang thiết bị mới');
            $('#facility-form')[0].reset();
            $('#facility-id').val('');
            $('#facility-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#facility-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa thiết bị');
            $('#facility-id').val(id);
            $('#name').val($(this).data('name'));
            $('#number').val($(this).data('number'));
            $('#description').val($(this).data('description'));
            $('#status').val($(this).data('status'));
            $('#position').val($(this).data('position'));
            $('#need_user_id').val($(this).data('need-user-id'));
            $('#manager_user_id').val($(this).data('manager-user-id'));
            $('#day').val($(this).data('day'));
            $('#note').val($(this).data('note'));

            $('#facility-drawer').removeClass('translate-x-full');
        });

        $('#facility-form').submit(function(e) {
            e.preventDefault();
            var id = $('#facility-id').val();
            var url = id ? '/hr/facilities/update/' + id : "{{ route('hr.facilities.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#facility-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa thiết bị này?',
                text: "Dữ liệu bàn giao của thiết bị này sẽ bị xóa khỏi hồ sơ lưu trữ!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/hr/facilities/destroy/' + id,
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
