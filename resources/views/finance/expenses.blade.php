@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Quản lý Thu & Chi tiêu</h1>
            <p class="text-sm text-secondary mt-1">Ghi chép giao dịch, phân loại khoản chi và nguồn quỹ ATM thanh toán.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Ghi nhận giao dịch mới
        </button>
    </div>

    <!-- Main Table Container -->
    <div class="glass-panel p-6">
        <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-white/5">
            <select id="f_type_fee" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-secondary focus:border-[#00e5ff] focus:outline-none min-w-[150px]">
                <option value="" class="bg-[#141823]">Chọn loại chi phí</option>
                @foreach ($typeFees as $tf)
                    <option value="{{ $tf->id }}" class="bg-[#141823]">{{ $tf->name }} ({{ $tf->type == 1 ? 'Thu' : 'Chi' }})</option>
                @endforeach
            </select>
            <select id="f_atm" class="bg-white/5 border border-white/10 rounded-lg px-3 py-2 text-xs text-white placeholder-secondary focus:border-[#00e5ff] focus:outline-none min-w-[150px]">
                <option value="" class="bg-[#141823]">Chọn tài khoản quỹ</option>
                @foreach ($atms as $atm)
                    <option value="{{ $atm->id }}" class="bg-[#141823]">{{ $atm->name }}</option>
                @endforeach
            </select>
            <button id="btn-clear" class="px-3.5 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Xóa lọc</button>
        </div>

        <div class="table-responsive">
            <table id="expenses-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Ngày</th>
                        <th>Nội dung</th>
                        <th>Số tiền</th>
                        <th>Phân loại</th>
                        <th>Quỹ ATM</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Slide drawer form / Modal -->
<div id="form-drawer" class="fixed inset-y-0 right-0 z-50 w-[420px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Ghi nhận giao dịch</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="expense-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="expense-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày giao dịch</label>
            <input type="date" id="day" name="day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Nội dung / Diễn giải</label>
            <input type="text" id="content" name="content" class="premium-input text-sm" placeholder="VD: Mua vật tư văn phòng..." required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số tiền (VNĐ)</label>
            <input type="number" id="money" name="money" class="premium-input text-sm" placeholder="VD: 500000" min="0" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Phân loại danh mục</label>
            <select id="type_fee_id" name="type_fee_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn phân loại</option>
                @foreach ($typeFees as $tf)
                    <option value="{{ $tf->id }}" class="bg-[#141823]">{{ $tf->name }} ({{ $tf->type == 1 ? 'Thu' : 'Chi' }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tài khoản ATM thanh toán</label>
            <select id="atm_id" name="atm_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn tài khoản ATM</option>
                @foreach ($atms as $atm)
                    <option value="{{ $atm->id }}" class="bg-[#141823]">{{ $atm->name }} ({{ $atm->code }})</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_10px_rgba(0,229,255,0.2)]">Lưu giao dịch</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#expenses-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('finance.expenses.data') }}",
                data: function(d) {
                    d.type_fee_id = $('#f_type_fee').val();
                    d.atm_id = $('#f_atm').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'day', name: 'day' },
                { data: 'content', name: 'content' },
                { data: 'money', name: 'money' },
                { data: 'type_fee_name', name: 'type_fee_name' },
                { data: 'atm_name', name: 'atm_name' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        $('#f_type_fee, #f_atm').change(function() {
            table.ajax.reload();
        });

        $('#btn-clear').click(function() {
            $('#f_type_fee, #f_atm').val('');
            table.ajax.reload();
        });

        // Drawer Controls
        $('#btn-create').click(function() {
            $('#drawer-title').text('Ghi nhận giao dịch mới');
            $('#expense-form')[0].reset();
            $('#expense-id').val('');
            $('#form-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#form-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            var day = $(this).data('day');
            var content = $(this).data('content');
            var money = $(this).data('money');
            var type_fee_id = $(this).data('type-fee-id');
            var atm_id = $(this).data('atm-id');

            $('#drawer-title').text('Chỉnh sửa giao dịch');
            $('#expense-id').val(id);
            $('#day').val(day ? day.split(' ')[0] : '');
            $('#content').val(content);
            $('#money').val(money);
            $('#type_fee_id').val(type_fee_id);
            $('#atm_id').val(atm_id);

            $('#form-drawer').removeClass('translate-x-full');
        });

        $('#expense-form').submit(function(e) {
            e.preventDefault();
            var id = $('#expense-id').val();
            var url = id ? '/finance/expenses/update/' + id : "{{ route('finance.expenses.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#form-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    } else {
                        Swal.fire('Thất bại!', res.message, 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Lỗi!', 'Vui lòng kiểm tra lại các trường thông tin.', 'error');
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa giao dịch này?',
                text: "Khoản ngân quỹ sẽ được cộng/trừ lại tương ứng!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/finance/expenses/destroy/' + id,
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
