@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Chiến dịch Tuyển dụng</h1>
            <p class="text-sm text-secondary mt-1">Lập kế hoạch bổ sung nhân lực phòng ban, theo dõi tiến trình tuyển dụng và đánh giá.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Tạo chiến dịch tuyển dụng
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="recruitments-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Bộ phận</th>
                        <th>Vị trí tuyển</th>
                        <th>Số lượng</th>
                        <th>Độ ưu tiên</th>
                        <th>Hạn chót</th>
                        <th>Người chịu trách nhiệm</th>
                        <th>Kênh mạng xã hội</th>
                        <th>Trạng thái</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="rec-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Chiến dịch tuyển dụng</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="rec-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="rec-id">

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Bộ phận</label>
                <select id="part_id" name="part_id" class="premium-input text-sm" required>
                    <option value="" class="bg-[#141823]">Chọn bộ phận</option>
                    @foreach ($parts as $p)
                        <option value="{{ $p->id }}" class="bg-[#141823]">{{ $p->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Vị trí chức danh</label>
                <select id="position_id" name="position_id" class="premium-input text-sm" required>
                    <option value="" class="bg-[#141823]">Chọn vị trí</option>
                    @foreach ($positions as $pos)
                        <option value="{{ $pos->id }}" class="bg-[#141823]">{{ $pos->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số lượng cần tuyển</label>
                <input type="number" id="number" name="number" class="premium-input text-sm" placeholder="VD: 5" min="1" required>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Độ ưu tiên</label>
                <select id="prioritize" name="prioritize" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Thấp</option>
                    <option value="1" class="bg-[#141823]">Trung bình</option>
                    <option value="2" class="bg-[#141823]">Cao</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Hạn chót chiến dịch</label>
            <input type="date" id="deadline" name="deadline" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người phụ trách (Recruiter)</label>
            <select id="user_id" name="user_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn nhân viên tuyển dụng</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Kênh đăng bài (Mạng xã hội)</label>
            <input type="text" id="social" name="social" class="premium-input text-sm" placeholder="VD: Facebook, LinkedIn, TopCV">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Kết quả chung</label>
                <select id="result" name="result" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Chưa đạt</option>
                    <option value="1" class="bg-[#141823]">Đạt chỉ tiêu</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Trạng thái chiến dịch</label>
                <select id="status" name="status" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Đang tuyển</option>
                    <option value="1" class="bg-[#141823]">Hoàn thành</option>
                    <option value="2" class="bg-[#141823]">Quá hạn / Trễ</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Vướng mắc / Trở ngại</label>
            <input type="text" id="obstacle" name="obstacle" class="premium-input text-sm" placeholder="VD: Ứng viên deal lương cao...">
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Giải pháp thực hiện</label>
            <input type="text" id="solution" name="solution" class="premium-input text-sm" placeholder="VD: Tăng tuyển dụng qua FB Ads...">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu chiến dịch</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#recruitments-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('hr.recruitments.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'part_name', name: 'part_name' },
                { data: 'position_name', name: 'position_name' },
                { data: 'number', name: 'number' },
                { data: 'prioritize', name: 'prioritize' },
                { data: 'deadline', name: 'deadline', render: function(data) {
                    return data ? dateFmt(data) : 'Chưa set';
                }},
                { data: 'user_name', name: 'user_name' },
                { data: 'social', name: 'social' },
                { data: 'status', name: 'status' },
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
            $('#drawer-title').text('Tạo chiến dịch tuyển dụng mới');
            $('#rec-form')[0].reset();
            $('#rec-id').val('');
            $('#rec-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#rec-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa tuyển dụng');
            $('#rec-id').val(id);
            $('#part_id').val($(this).data('part-id'));
            $('#position_id').val($(this).data('position-id'));
            $('#number').val($(this).data('number'));
            $('#prioritize').val($(this).data('prioritize'));
            $('#deadline').val($(this).data('deadline'));
            $('#user_id').val($(this).data('user-id'));
            $('#social').val($(this).data('social'));
            $('#result').val($(this).data('result'));
            $('#status').val($(this).data('status'));
            $('#obstacle').val($(this).data('obstacle'));
            $('#solution').val($(this).data('solution'));

            $('#rec-drawer').removeClass('translate-x-full');
        });

        $('#rec-form').submit(function(e) {
            e.preventDefault();
            var id = $('#rec-id').val();
            var url = id ? '/hr/recruitments/update/' + id : "{{ route('hr.recruitments.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#rec-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa chiến dịch này?',
                text: "Ứng viên liên quan đến chiến dịch này cũng sẽ bị mất liên kết!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/hr/recruitments/destroy/' + id,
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
