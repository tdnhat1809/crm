@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Bán Hàng</h1>
            <p class="text-sm text-secondary mt-1">Hóa đơn bán hàng tổng hợp, theo dõi doanh thu, lợi nhuận thực nhận trên từng lô hàng.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Tạo hóa đơn bán hàng
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="sells-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên đơn bán hàng</th>
                        <th>Lô vận chuyển liên kết</th>
                        <th>Doanh thu lô (Revenue)</th>
                        <th>Lợi nhuận thực (Profit)</th>
                        <th>Lưu kho bãi?</th>
                        <th>Trạng thái bán</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="sell-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Đơn bán hàng</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="sell-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="sell-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên đơn bán hàng</label>
            <input type="text" id="name" name="name" class="premium-input text-sm" placeholder="VD: Hóa đơn sỉ Hạt Điều ngày 04/07" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn lô vận chuyển liên kết</label>
            <select id="shipment_id" name="shipment_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn lô hàng</option>
                @foreach ($shipments as $sh)
                    <option value="{{ $sh->id }}" class="bg-[#141823]">Lô #{{ $sh->id }} (Phí xe: {{ number_format($sh->car_money) }} đ)</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Doanh thu lô (VNĐ)</label>
                <input type="number" id="shipment_revenue" name="shipment_revenue" class="premium-input text-sm" min="0" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Lợi nhuận thực (VNĐ)</label>
                <input type="number" id="profit" name="profit" class="premium-input text-sm" min="0" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Có lưu kho không?</label>
                <select id="storage" name="storage" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Không</option>
                    <option value="1" class="bg-[#141823]">Có</option>
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Trạng thái đơn</label>
                <select id="status" name="status" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Chưa bán</option>
                    <option value="1" class="bg-[#141823]">Đã bán xong</option>
                    <option value="2" class="bg-[#141823]">Lưu kho</option>
                </select>
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu hóa đơn</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#sells-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('sales.sells.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'shipment_info', name: 'shipment_info' },
                { data: 'shipment_revenue', name: 'shipment_revenue' },
                { data: 'profit', name: 'profit' },
                { data: 'storage', name: 'storage', render: function(data) {
                    return data == 1 ? '<span class="text-[#00e5ff]">Có</span>' : 'Không';
                }},
                { data: 'status', name: 'status' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#btn-create').click(function() {
            $('#drawer-title').text('Tạo hóa đơn bán hàng mới');
            $('#sell-form')[0].reset();
            $('#sell-id').val('');
            $('#sell-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#sell-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa hóa đơn');
            $('#sell-id').val(id);
            $('#name').val($(this).data('name'));
            $('#shipment_id').val($(this).data('shipment-id'));
            $('#shipment_revenue').val($(this).data('revenue'));
            $('#profit').val($(this).data('profit'));
            $('#storage').val($(this).data('storage'));
            $('#status').val($(this).data('status'));

            $('#sell-drawer').removeClass('translate-x-full');
        });

        $('#sell-form').submit(function(e) {
            e.preventDefault();
            var id = $('#sell-id').val();
            var url = id ? '/sales/sells/update/' + id : "{{ route('sales.sells.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#sell-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa hóa đơn?',
                text: "Hành động này sẽ giải phóng liên kết sản phẩm bán lẻ liên quan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/sales/sells/destroy/' + id,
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
