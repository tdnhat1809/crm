@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Khách hàng (CRM)</h1>
            <p class="text-sm text-secondary mt-1">Thông tin khách hàng, phân cấp tiềm năng và phân công nhân sự chăm sóc.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm khách hàng mới
        </button>
    </div>

    <!-- Main Table Container -->
    <div class="glass-panel p-6">
        <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-white/5">
            <select id="f_classify" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:border-[#00e5ff] focus:outline-none min-w-[150px]">
                <option value="" class="bg-[#141823]">Lọc phân loại</option>
                <option value="0" class="bg-[#141823]">Hết hàng</option>
                <option value="1" class="bg-[#141823]">Còn hàng</option>
            </select>
            <select id="f_potential" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:border-[#00e5ff] focus:outline-none min-w-[150px]">
                <option value="" class="bg-[#141823]">Lọc tiềm năng</option>
                <option value="0" class="bg-[#141823]">Nhỏ</option>
                <option value="1" class="bg-[#141823]">Vừa</option>
                <option value="2" class="bg-[#141823]">Lớn</option>
            </select>
            <button id="btn-clear" class="px-3.5 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Xóa lọc</button>
        </div>

        <div class="table-responsive">
            <table id="customers-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                        <th>Nguồn khách</th>
                        <th>Phân loại hàng</th>
                        <th>Quy mô</th>
                        <th>Người chăm sóc</th>
                        <th>Tiềm năng</th>
                        <th>Ghi chú</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="customer-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Khách hàng</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="customer-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="customer-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Họ tên khách hàng</label>
            <input type="text" id="fullname" name="fullname" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số điện thoại</label>
            <input type="text" id="phone" name="phone" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Địa chỉ</label>
            <input type="text" id="address" name="address" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Nguồn khách hàng</label>
            <input type="text" id="source" name="source" class="premium-input text-sm" placeholder="VD: Facebook, Quảng cáo, Người quen giới thiệu...">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Phân loại hàng hóa</label>
                <select id="classify" name="classify" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Hết hàng</option>
                    <option value="1" class="bg-[#141823]">Còn hàng</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Mức độ tiềm năng</label>
                <select id="potential" name="potential" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Nhỏ</option>
                    <option value="1" class="bg-[#141823]">Vừa</option>
                    <option value="2" class="bg-[#141823]">Lớn</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Quy mô mua hàng</label>
                <select id="scale" name="scale" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Nhỏ</option>
                    <option value="1" class="bg-[#141823]">Vừa</option>
                    <option value="2" class="bg-[#141823]">Lớn</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Nhân viên chăm sóc</label>
                <select id="care_customer_id" name="care_customer_id" class="premium-input text-sm">
                    <option value="" class="bg-[#141823]">Chọn nhân viên</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Sản phẩm tiếp cận bán</label>
            <input type="text" id="product_sale" name="product_sale" class="premium-input text-sm">
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Thông tin chi tiết thêm</label>
            <textarea id="information" name="information" class="premium-input text-sm h-16"></textarea>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ghi chú</label>
            <input type="text" id="note" name="note" class="premium-input text-sm">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu khách hàng</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#customers-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('logistics.customers.data') }}",
                data: function(d) {
                    d.classify = $('#f_classify').val();
                    d.potential = $('#f_potential').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'fullname', name: 'fullname' },
                { data: 'phone', name: 'phone' },
                { data: 'address', name: 'address' },
                { data: 'source', name: 'source' },
                { data: 'classify', name: 'classify' },
                { data: 'scale', name: 'scale', render: function(data) {
                    return data == 2 ? 'Lớn' : (data == 1 ? 'Vừa' : 'Nhỏ');
                }},
                { data: 'care_user_name', name: 'care_user_name' },
                { data: 'potential', name: 'potential' },
                { data: 'note', name: 'note' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#f_classify, #f_potential').change(function() {
            table.ajax.reload();
        });

        $('#btn-clear').click(function() {
            $('#f_classify, #f_potential').val('');
            table.ajax.reload();
        });

        $('#btn-create').click(function() {
            $('#drawer-title').text('Thêm khách hàng mới');
            $('#customer-form')[0].reset();
            $('#customer-id').val('');
            $('#customer-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#customer-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa khách hàng');
            $('#customer-id').val(id);
            $('#fullname').val($(this).data('fullname'));
            $('#phone').val($(this).data('phone'));
            $('#address').val($(this).data('address'));
            $('#source').val($(this).data('source'));
            $('#classify').val($(this).data('classify'));
            $('#product_sale').val($(this).data('product-sale'));
            $('#scale').val($(this).data('scale'));
            $('#care_customer_id').val($(this).data('care-user-id'));
            $('#information').val($(this).data('information'));
            $('#potential').val($(this).data('potential'));
            $('#note').val($(this).data('note'));

            $('#customer-drawer').removeClass('translate-x-full');
        });

        $('#customer-form').submit(function(e) {
            e.preventDefault();
            var id = $('#customer-id').val();
            var url = id ? '/logistics/customers/update/' + id : "{{ route('logistics.customers.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#customer-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa khách hàng?',
                text: "Lịch sử cuộc gọi chăm sóc và vận đơn liên quan có thể bị ảnh hưởng!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/logistics/customers/destroy/' + id,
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
