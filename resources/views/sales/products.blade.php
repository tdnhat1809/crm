@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Danh Mục Sản Phẩm</h1>
            <p class="text-sm text-secondary mt-1">Hồ sơ sản phẩm, định giá niêm yết, số lượng nhập xuất liên kết với từng đợt giao hàng.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm sản phẩm mới
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="products-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên sản phẩm</th>
                        <th>Số lượng nhập (In)</th>
                        <th>Số lượng xuất (Out)</th>
                        <th>Đơn giá niêm yết</th>
                        <th>Lô vận chuyển liên kết</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="product-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Sản phẩm</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="product-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="product-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên sản phẩm</label>
            <input type="text" id="name" name="name" class="premium-input text-sm" placeholder="VD: Hạt điều rang tỏi ớt hũ 500g" required>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng nhập (In)</label>
                <input type="number" id="number_in" name="number_in" class="premium-input text-sm" min="0" required>
            </div>
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng xuất (Out)</label>
                <input type="number" id="number_out" name="number_out" class="premium-input text-sm" min="0" required>
            </div>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Giá niêm yết (VNĐ)</label>
            <input type="number" id="price" name="price" class="premium-input text-sm" placeholder="VD: 120000" min="0" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn lô vận chuyển liên kết</label>
            <select id="shipment_id" name="shipment_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn lô giao hàng</option>
                @foreach ($shipments as $sh)
                    <option value="{{ $sh->id }}" class="bg-[#141823]">Lô #{{ $sh->id }} (Chi phí xe: {{ number_format($sh->car_money) }} đ)</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu sản phẩm</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#products-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('sales.products.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'number_in', name: 'number_in', render: function(data) {
                    return '<span class="text-[#39ff14]">' + data + ' kg</span>';
                }},
                { data: 'number_out', name: 'number_out', render: function(data) {
                    return '<span class="text-[#ff3b30]">' + data + ' kg</span>';
                }},
                { data: 'price', name: 'price', render: function(data) {
                    return numberFormat(data) + ' đ';
                }},
                { data: 'shipment_info', name: 'shipment_info' },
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
            $('#drawer-title').text('Thêm sản phẩm mới');
            $('#product-form')[0].reset();
            $('#product-id').val('');
            $('#product-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#product-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa sản phẩm');
            $('#product-id').val(id);
            $('#name').val($(this).data('name'));
            $('#number_in').val($(this).data('number-in'));
            $('#number_out').val($(this).data('number-out'));
            $('#price').val($(this).data('price'));
            $('#shipment_id').val($(this).data('shipment-id'));

            $('#product-drawer').removeClass('translate-x-full');
        });

        $('#product-form').submit(function(e) {
            e.preventDefault();
            var id = $('#product-id').val();
            var url = id ? '/sales/products/update/' + id : "{{ route('sales.products.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#product-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa sản phẩm này?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/sales/products/destroy/' + id,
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
