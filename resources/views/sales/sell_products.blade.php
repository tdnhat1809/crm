@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Chi tiết Bán Sản Phẩm</h1>
            <p class="text-sm text-secondary mt-1">Quản lý bán lẻ, đóng gói đóng bao hạt, phương thức giao vận và số dư ATM thu về.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Ghi nhận bán sản phẩm
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="sell-products-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Ngày bán</th>
                        <th>Khách hàng</th>
                        <th>Sản phẩm</th>
                        <th>Số lượng bán</th>
                        <th>Giá bán lẻ</th>
                        <th>Doanh thu thu về</th>
                        <th>Quỹ nhận tiền</th>
                        <th>Đóng bao?</th>
                        <th>Đóng bao (SL)</th>
                        <th>Vận chuyển</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="sp-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Giao dịch bán sản phẩm</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="sp-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="sp-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày bán hàng</label>
            <input type="date" id="sell_day" name="sell_day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider font-heading">Hóa đơn bán hàng liên kết</label>
            <select id="sell_id" name="sell_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn hóa đơn bán hàng</option>
                @foreach ($sells as $s)
                    <option value="{{ $s->id }}" class="bg-[#141823]">{{ $s->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên khách hàng mua</label>
            <input type="text" id="fullname_customer" name="fullname_customer" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Chọn sản phẩm bán</label>
            <select id="product_id" name="product_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn sản phẩm</option>
                @foreach ($products as $p)
                    <option value="{{ $p->id }}" class="bg-[#141823]">{{ $p->name }} (Giá gốc: {{ number_format($p->price) }} đ)</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng bán</label>
                <input type="number" id="number_sell" name="number_sell" class="premium-input text-sm" min="1" required>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Đơn giá bán lẻ</label>
                <input type="number" id="price_sell" name="price_sell" class="premium-input text-sm" min="0" required>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Doanh thu tạm tính (VNĐ)</label>
                <input type="number" id="revenue" name="revenue" class="premium-input text-sm" min="0" required>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tài khoản quỹ ATM nhận tiền</label>
                <select id="atm_id" name="atm_id" class="premium-input text-sm" required>
                    <option value="" class="bg-[#141823]">Chọn quỹ ATM</option>
                    @foreach ($atms as $atm)
                        <option value="{{ $atm->id }}" class="bg-[#141823]">{{ $atm->name }} ({{ $atm->code }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Đóng bao hàng?</label>
                <select id="bagging" name="bagging" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Chưa đóng bao</option>
                    <option value="1" class="bg-[#141823]">Đã đóng bao</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng bao đóng</label>
                <input type="number" id="number_bagging" name="number_bagging" class="premium-input text-sm" min="0">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Hình thức vận chuyển</label>
            <input type="text" id="transport" name="transport" class="premium-input text-sm" placeholder="VD: Xe máy, Xe tải 2 tấn, Khách tự chở">
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ghi chú</label>
            <input type="text" id="note" name="note" class="premium-input text-sm">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu giao dịch</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#sell-products-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('sales.sell_products.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'sell_day', name: 'sell_day' },
                { data: 'fullname_customer', name: 'fullname_customer' },
                { data: 'product_name', name: 'product_name' },
                { data: 'number_sell', name: 'number_sell' },
                { data: 'price_sell', name: 'price_sell', render: function(data) {
                    return numberFormat(data) + ' đ';
                }},
                { data: 'revenue', name: 'revenue', render: function(data) {
                    return '<span class="font-bold text-[#39ff14]">' + numberFormat(data) + ' đ</span>';
                }},
                { data: 'atm.name', name: 'atm.name', defaultContent: 'N/A' },
                { data: 'bagging', name: 'bagging' },
                { data: 'number_bagging', name: 'number_bagging', defaultContent: '0' },
                { data: 'transport', name: 'transport', defaultContent: 'N/A' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        function numberFormat(val) {
            return Number(val).toLocaleString('vi-VN');
        }

        // Auto calculation helper
        $('#number_sell, #price_sell').on('input', function() {
            var qty = parseInt($('#number_sell').val()) || 0;
            var price = parseInt($('#price_sell').val()) || 0;
            $('#revenue').val(qty * price);
        });

        $('#btn-create').click(function() {
            $('#drawer-title').text('Ghi nhận sản phẩm bán mới');
            $('#sp-form')[0].reset();
            $('#sp-id').val('');
            $('#sp-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#sp-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa bán sản phẩm');
            $('#sp-id').val(id);
            $('#sell_day').val($(this).data('sell-day') ? $(this).data('sell-day').split(' ')[0] : '');
            $('#sell_id').val($(this).data('sell-id'));
            $('#fullname_customer').val($(this).data('fullname-customer'));
            $('#product_id').val($(this).data('product-id'));
            $('#number_sell').val($(this).data('number-sell'));
            $('#price_sell').val($(this).data('price-sell'));
            $('#revenue').val($(this).data('revenue'));
            $('#atm_id').val($(this).data('atm-id'));
            $('#bagging').val($(this).data('bagging'));
            $('#number_bagging').val($(this).data('number-bagging'));
            $('#transport').val($(this).data('transport'));
            $('#note').val($(this).data('note'));

            $('#sp-drawer').removeClass('translate-x-full');
        });

        $('#sp-form').submit(function(e) {
            e.preventDefault();
            var id = $('#sp-id').val();
            var url = id ? '/sales/sell-products/update/' + id : "{{ route('sales.sell_products.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#sp-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa giao dịch bán lẻ này?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/sales/sell-products/destroy/' + id,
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
