@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Đơn hàng Vận chuyển</h1>
            <p class="text-sm text-secondary mt-1">Đơn giao vận lô hàng, kiểm soát chi phí xe cộ và liên kết khách hàng thụ hưởng.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm đơn hàng vận chuyển
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="shipments-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Mã đơn (Shipment ID)</th>
                        <th>Chi phí xe (Car Money)</th>
                        <th>Lịch trình xếp lô liên kết</th>
                        <th>Khách hàng thụ hưởng</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="shipment-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Đơn hàng vận chuyển</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="shipment-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="shipment-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chi phí vận chuyển xe (VNĐ)</label>
            <input type="number" id="car_money" name="car_money" class="premium-input text-sm" placeholder="VD: 1500000" min="0" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn lịch trình xếp lô liên kết</label>
            <select id="arrange_id" name="arrange_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn xếp lô</option>
                @foreach ($arranges as $arr)
                    <option value="{{ $arr->id }}" class="bg-[#141823]">{{ $arr->name_arrange }} ({{ $arr->day ? date('d-m-Y', strtotime($arr->day)) : '' }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn khách hàng</label>
            <select id="customer_id" name="customer_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn khách hàng</option>
                @foreach ($customers as $c)
                    <option value="{{ $c->id }}" class="bg-[#141823]">{{ $c->fullname }} ({{ $c->phone }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu đơn hàng</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#shipments-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('logistics.shipments.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'id', name: 'id' },
                { data: 'car_money', name: 'car_money' },
                { data: 'arrange_info', name: 'arrange_info' },
                { data: 'customer_info', name: 'customer_info' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#btn-create').click(function() {
            $('#drawer-title').text('Tạo đơn vận chuyển mới');
            $('#shipment-form')[0].reset();
            $('#shipment-id').val('');
            $('#shipment-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#shipment-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa đơn vận chuyển');
            $('#shipment-id').val(id);
            $('#car_money').val($(this).data('car-money'));
            $('#arrange_id').val($(this).data('arrange-id'));
            $('#customer_id').val($(this).data('customer-id'));
            $('#shipment-drawer').removeClass('translate-x-full');
        });

        $('#shipment-form').submit(function(e) {
            e.preventDefault();
            var id = $('#shipment-id').val();
            var url = id ? '/logistics/shipments/update/' + id : "{{ route('logistics.shipments.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#shipment-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa đơn vận chuyển?',
                text: "Lưu ý hành động này không thể khôi phục lại!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/logistics/shipments/destroy/' + id,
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
