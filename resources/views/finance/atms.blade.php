@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Danh sách Tài khoản Quỹ ATM</h1>
            <p class="text-sm text-secondary mt-1">Quản lý tài khoản ngân hàng, số dư ban đầu và số dư khả dụng thực tế.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm tài khoản mới
        </button>
    </div>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($atms as $atm)
            <div class="glass-panel p-6 flex flex-col justify-between h-48 border border-white/5 relative">
                <div>
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-[10px] bg-white/5 text-[#00e5ff] border border-white/10 px-2.5 py-0.5 rounded-full font-mono">{{ $atm->code }}</span>
                            <h3 class="text-lg font-bold text-white mt-2">{{ $atm->name }}</h3>
                        </div>
                        <div class="flex gap-2">
                            <button class="text-secondary hover:text-[#00e5ff] btn-edit transition-colors" 
                                    data-id="{{ $atm->id }}" 
                                    data-name="{{ $atm->name }}" 
                                    data-code="{{ $atm->code }}" 
                                    data-money-start="{{ $atm->money_start }}">
                                <i class="fas fa-edit text-sm"></i>
                            </button>
                            <button class="text-secondary hover:text-[#ff3b30] btn-delete transition-colors" 
                                    data-id="{{ $atm->id }}">
                                <i class="fas fa-trash text-sm"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-white/5 flex justify-between items-end">
                    <div>
                        <span class="text-[10px] text-secondary uppercase block">Số dư khởi tạo</span>
                        <span class="text-sm font-semibold text-secondary">{{ number_format($atm->money_start) }} đ</span>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] text-secondary uppercase block">Số dư hiện tại</span>
                        <span class="text-xl font-bold text-[#39ff14]">{{ number_format($atm->money_now) }} đ</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12 glass-panel text-secondary">
                Không tìm thấy tài khoản ATM nào. Hãy tạo tài khoản mới.
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Drawer for ATM creation/edit -->
<div id="atm-drawer" class="fixed inset-y-0 right-0 z-50 w-[400px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Thêm tài khoản ATM</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="atm-form" class="flex flex-col gap-5">
        @csrf
        <input type="hidden" id="atm-id">

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Tên tài khoản / Ngân hàng</label>
            <input type="text" id="name" name="name" class="premium-input text-sm" placeholder="VD: Vietcombank - Chi nhánh Hà Nội" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số tài khoản (Code)</label>
            <input type="text" id="code" name="code" class="premium-input text-sm" placeholder="VD: 10243288412" required>
        </div>

        <div class="flex flex-col gap-2">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số dư ban đầu (Khởi tạo)</label>
            <input type="number" id="money_start" name="money_start" class="premium-input text-sm" placeholder="VD: 50000000" min="0" required>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-6 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_10px_rgba(0,229,255,0.2)]">Lưu tài khoản</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Drawer toggle
        $('#btn-create').click(function() {
            $('#drawer-title').text('Thêm tài khoản ATM mới');
            $('#atm-form')[0].reset();
            $('#atm-id').val('');
            $('#atm-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#atm-drawer').addClass('translate-x-full');
        });

        $('.btn-edit').click(function() {
            var id = $(this).data('id');
            var name = $(this).data('name');
            var code = $(this).data('code');
            var money_start = $(this).data('money-start');

            $('#drawer-title').text('Chỉnh sửa tài khoản');
            $('#atm-id').val(id);
            $('#name').val(name);
            $('#code').val(code);
            $('#money_start').val(money_start);

            $('#atm-drawer').removeClass('translate-x-full');
        });

        $('#atm-form').submit(function(e) {
            e.preventDefault();
            var id = $('#atm-id').val();
            var url = id ? '/finance/atms/update/' + id : "{{ route('finance.atms.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success').then(() => location.reload());
                    }
                }
            });
        });

        $('.btn-delete').click(function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Bạn có chắc chắn?',
                text: "Xóa tài khoản này có thể ảnh hưởng đến kết toán các giao dịch liên quan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/finance/atms/destroy/' + id,
                        type: 'DELETE',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(res) {
                            Swal.fire('Đã xóa!', res.message, 'success').then(() => location.reload());
                        }
                    });
                }
            });
        });
    });
</script>
@endpush

@include('layouts/parts/footer')
