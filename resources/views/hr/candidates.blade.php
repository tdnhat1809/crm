@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-3xl font-bold font-heading text-white">Danh sách Ứng viên tuyển dụng</h1>
            <p class="text-sm text-secondary mt-1">Thông tin liên hệ ứng viên, ngày hẹn phỏng vấn, kết quả phỏng vấn và ngày nhận việc.</p>
        </div>
        <button id="btn-create" class="px-4 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_15px_rgba(0,229,255,0.4)] flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm ứng viên mới
        </button>
    </div>

    <!-- Table -->
    <div class="glass-panel p-6">
        <div class="table-responsive">
            <table id="candidates-table" class="display table w-full">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên ứng viên</th>
                        <th>Điện thoại</th>
                        <th>Ngày sinh</th>
                        <th>Chiến dịch ứng tuyển</th>
                        <th>Phỏng vấn</th>
                        <th>Người phỏng vấn</th>
                        <th>Kết quả</th>
                        <th>Ghi chú</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Drawer Form -->
<div id="candidate-drawer" class="fixed inset-y-0 right-0 z-50 w-[450px] border-l border-white/5 bg-[#10141a]/95 backdrop-blur-lg shadow-2xl p-6 transition-transform duration-300 translate-x-full overflow-y-auto">
    <div class="flex justify-between items-center mb-6 pb-4 border-b border-white/5">
        <h3 id="drawer-title" class="text-lg font-bold text-white">Ứng viên</h3>
        <button id="btn-close-drawer" class="text-secondary hover:text-white transition-colors"><i class="fas fa-times text-lg"></i></button>
    </div>

    <form id="candidate-form" class="flex flex-col gap-4">
        @csrf
        <input type="hidden" id="candidate-id">

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Họ và tên ứng viên</label>
            <input type="text" id="name" name="name" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số điện thoại</label>
            <input type="text" id="phone" name="phone" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày sinh</label>
            <input type="date" id="birthday" name="birthday" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider font-heading">Chiến dịch tuyển dụng liên kết</label>
            <select id="recruitment_id" name="recruitment_id" class="premium-input text-sm" required>
                <option value="" class="bg-[#141823]">Chọn chiến dịch</option>
                @foreach ($recruitments as $rec)
                    <option value="{{ $rec->id }}" class="bg-[#141823]">{{ $rec->position ? $rec->position->name : 'N/A' }} (Tuyển thêm {{ $rec->number }} người)</option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Phỏng vấn?</label>
                <select id="interview" name="interview" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Không</option>
                    <option value="1" class="bg-[#141823]">Có</option>
                </select>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Kết quả</label>
                <select id="result" name="result" class="premium-input text-sm" required>
                    <option value="0" class="bg-[#141823]">Không đạt</option>
                    <option value="1" class="bg-[#141823]">Đạt chỉ tiêu</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày liên hệ nộp hồ sơ</label>
            <input type="datetime-local" id="day" name="day" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Người phụ trách phỏng vấn</label>
            <select id="user_id" name="user_id" class="premium-input text-sm">
                <option value="" class="bg-[#141823]">Chọn người phỏng vấn</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" class="bg-[#141823]">{{ $u->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày đi làm dự kiến (Nếu đạt)</label>
            <input type="datetime-local" id="day_work" name="day_work" class="premium-input text-sm" required>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ghi chú</label>
            <input type="text" id="note" name="note" class="premium-input text-sm">
        </div>

        <div class="flex justify-end gap-3 mt-4 pt-4 border-t border-white/5">
            <button type="button" id="btn-cancel" class="px-4 py-2 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</button>
            <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all">Lưu ứng viên</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        var table = $('#candidates-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('hr.candidates.data') }}",
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'name', name: 'name' },
                { data: 'phone', name: 'phone' },
                { data: 'birthday', name: 'birthday', render: function(data) {
                    return data ? dateOnly(data) : 'N/A';
                }},
                { data: 'recruitment_name', name: 'recruitment_name' },
                { data: 'interview', name: 'interview' },
                { data: 'interviewer_name', name: 'interviewer_name' },
                { data: 'result', name: 'result' },
                { data: 'note', name: 'note' },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/vi.json'
            }
        });

        function dateOnly(isoStr) {
            var date = new Date(isoStr);
            var d = date.getDate();
            var m = date.getMonth() + 1;
            var y = date.getFullYear();
            return (d < 10 ? '0' + d : d) + '-' + (m < 10 ? '0' + m : m) + '-' + y;
        }

        $('#btn-create').click(function() {
            $('#drawer-title').text('Thêm ứng viên mới');
            $('#candidate-form')[0].reset();
            $('#candidate-id').val('');
            $('#candidate-drawer').removeClass('translate-x-full');
        });

        $('#btn-close-drawer, #btn-cancel').click(function() {
            $('#candidate-drawer').addClass('translate-x-full');
        });

        $(document).on('click', '.btn-edit', function() {
            var id = $(this).data('id');
            $('#drawer-title').text('Chỉnh sửa ứng viên');
            $('#candidate-id').val(id);
            $('#name').val($(this).data('name'));
            $('#phone').val($(this).data('phone'));
            $('#birthday').val($(this).data('birthday'));
            $('#recruitment_id').val($(this).data('recruitment-id'));
            $('#interview').val($(this).data('interview'));
            $('#user_id').val($(this).data('user-id'));
            $('#result').val($(this).data('result'));
            $('#day').val($(this).data('day'));
            $('#day_work').val($(this).data('day-work'));
            $('#note').val($(this).data('note'));

            $('#candidate-drawer').removeClass('translate-x-full');
        });

        $('#candidate-form').submit(function(e) {
            e.preventDefault();
            var id = $('#candidate-id').val();
            var url = id ? '/hr/candidates/update/' + id : "{{ route('hr.candidates.store') }}";
            var type = id ? 'PUT' : 'POST';

            $.ajax({
                url: url,
                type: type,
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        Swal.fire('Thành công!', res.message, 'success');
                        $('#candidate-drawer').addClass('translate-x-full');
                        table.ajax.reload();
                    }
                }
            });
        });

        $(document).on('click', '.btn-delete', function() {
            var id = $(this).data('id');
            Swal.fire({
                title: 'Xóa ứng viên này?',
                text: "Dữ liệu ứng viên sẽ bị xóa vĩnh viễn khỏi hệ thống!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ff3b30',
                cancelButtonColor: 'rgba(255,255,255,0.1)',
                confirmButtonText: 'Đồng ý xóa'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/hr/candidates/destroy/' + id,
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
