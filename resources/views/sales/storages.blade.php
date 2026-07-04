@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Tồn Kho & Bãi</h1>
            <p class="text-sm text-secondary mt-1">Phân chia khu vực kho, kiểm soát lưu kho, liên kết các lô hàng nhập bãi bảo quản.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Khai báo khu vực kho
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="storages-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Khu vực kho bãi</th>
                        <th>Lô hàng đang lưu</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="storage-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Kho bãi</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="storage-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="storage-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên kho bãi / Khu vực</label>
            <input type="text" id="name_storage" name="name_storage" class="premium-input text-sm" placeholder="VD: Kho đông lạnh A - Kệ 03" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn lô hàng đang lưu trữ</label>
            <select id="shipment_id" name="shipment_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Không có / Trống</option>
                @foreach ($shipments as $sh)
                    <option value="{{ $sh->id }}" class="bg-[#141823]">Lô #{{ $sh->id }} (Chi phí xe: {{ number_format($sh->car_money) }} đ)</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu thông tin</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#storages-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('sales.storages.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name_storage', name: 'name_storage' },
                { data: 'shipment_info', name: 'shipment_info' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#btn-create').click(function() {
            $('#drawer-title').text('Khai báo kho mới');
            $('#storage-form')[0].reset();
            $('#storage-id').val('');
            $('#storage-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#storage-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa thông tin kho');
            $('#storage-id').val(id);
            $('#name_storage').val($(this).data('name-storage'));
            $('#shipment_id').val($(this).data('shipment-id'));

            $('#storage-drawer').removeClass('translate-x-full');
        });

        $('#storage-form').submit(function(e) {
            e.preventDefault();
            var id = $('#storage-id').val();
            var url = id ? '/sales/storages/update/' + id : "{{ route('sales.storages.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#storage-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa kho này?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/sales/storages/destroy/' + id,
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
