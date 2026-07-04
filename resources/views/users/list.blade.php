@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header Area -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold font-heading text-slate-900">Danh sách nhân sự</h1>
            <p class="text-xs text-slate-500 mt-1">Quản lý tài khoản hệ thống, phòng ban và phân quyền nhân viên.</p>
        </div>
        <a href="{{ route('users.create') }}" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-xs text-white font-semibold rounded-lg transition-all shadow-sm flex items-center gap-2">
            <i class="fas fa-plus"></i> Thêm tài khoản mới
        </a>
    </div>

    <!-- Filters & Main Table Container -->
    <div class="glass-panel p-6">
        
        <!-- Custom styled filter toolbar -->
        <div class="flex flex-wrap items-center gap-4 mb-6 pb-6 border-b border-slate-100">
            <div class="flex flex-wrap items-center gap-3">
                <select id="f_status" class="premium-input text-xs min-w-[140px]">
                    <option value="">Trạng thái</option>
                </select>
                <select id="f_part" class="premium-input text-xs min-w-[140px]">
                    <option value="">Bộ phận</option>
                </select>
                <select id="f_team" class="premium-input text-xs min-w-[140px]">
                    <option value="">Đội nhóm</option>
                </select>
                <select id="f_type_account" class="premium-input text-xs min-w-[140px]">
                    <option value="">Loại tài khoản</option>
                </select>
                <button id="btn-clear-filters" class="px-3.5 py-2 bg-white border border-slate-200 hover:bg-slate-50 rounded-lg text-xs text-slate-600 transition-colors shadow-sm">
                    <i class="fas fa-undo mr-1"></i> Xóa lọc
                </button>
            </div>
        <!-- DataTable -->
        <div class="table-responsive">
            <table id="users-table" class="display table w-full" style="width:100%">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Ngày sinh</th>
                        <th>Giới tính</th>
                        <th>Bộ phận</th>
                        <th>Vị trí</th>
                        <th>Hình thức</th>
                        <th>Đội nhóm</th>
                        <th>SĐT</th>
                        <th>Địa chỉ</th>
                        <th>Trạng thái</th>
                        <th>Ngày bắt đầu</th>
                        <th>Ngày nghỉ việc</th>
                        <th>Loại tài khoản</th>
                        <th>Tác vụ</th>
                    </tr>
                </thead>
            </table>
        </div>

    </div>
</div>

@push('scripts')
    <script>
        $(function () {
            var DT = $('#users-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: '{!! route('users.data') !!}',
                    data: function (d) {
                        d.status = $('#f_status').val();
                        d.part_id = $('#f_part').val();
                        d.team_id = $('#f_team').val();
                        d.type_account_id = $('#f_type_account').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', sortable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'email', name: 'email' },
                    { data: 'birthday', name: 'birthday' },
                    { data: 'sex', name: 'sex' },
                    { data: 'part_name', name: 'part_name' },
                    { data: 'position_name', name: 'position_name' },
                    { data: 'type_work', name: 'type_work' },
                    { data: 'team_name', name: 'team_name' },
                    { data: 'phone', name: 'phone' },
                    { data: 'address', name: 'address' },
                    { data: 'status', name: 'status' },
                    { data: 'start_day', name: 'start_day' },
                    { data: 'end_day', name: 'end_day' },
                    { data: 'type_account_name', name: 'type_account_name' },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                dom: 'lfrtip',
                initComplete: function() {
                    $.getJSON("{{ route('users.filters') }}")
                        .done(res => {
                            fill('#f_status', res.status_f);
                            fill('#f_part', res.part_f);
                            fill('#f_team', res.team_f);
                            fill('#f_type_account', res.role_f);
                        });
                        
                    function fill(selector, items){
                        var element = $(selector);
                        if(!items){
                            items = [];
                        }
                        element.find('option:not([value=""])').remove();
                        items.forEach(function(item){
                            var option = new Option(item.text, item.id);
                            element.append(option);
                        });
                    }

                    $(document).on('change', '#f_status, #f_part, #f_team, #f_type_account', function(){
                        DT.ajax.reload();
                    });

                    $(document).on('click', '#btn-clear-filters', function(){
                        $('#f_status, #f_part, #f_team, #f_type_account').val('');
                        DT.ajax.reload();
                    });

                    $(document).on('click', '.btn-delete', function(){
                        var id = $(this).data('id');
                        Swal.fire({
                            title: 'Bạn có chắc chắn?',
                            text: "Hành động này sẽ xóa tài khoản nhân sự vĩnh viễn!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ff3b30',
                            cancelButtonColor: 'rgba(255,255,255,0.1)',
                            confirmButtonText: 'Đồng ý xóa',
                            cancelButtonText: 'Hủy'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                $.ajax({
                                    url: '/users/' + id,
                                    type: 'DELETE',
                                    data: {
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function(res) {
                                        if (res.success) {
                                            Swal.fire('Đã xóa!', res.message, 'success');
                                            DT.ajax.reload();
                                        } else {
                                            Swal.fire('Lỗi!', 'Có lỗi xảy ra: ' + res.message, 'error');
                                        }
                                    },
                                    error: function() {
                                        Swal.fire('Lỗi!', 'Không thể kết nối đến máy chủ.', 'error');
                                    }
                                });
                            }
                        });
                    });
                },
                language: {
                    processing: "Đang tải dữ liệu...",
                    search: "Tìm kiếm:",
                    lengthMenu: "Hiển thị _MENU_ bản ghi",
                    info: "Hiển thị từ _START_ đến _END_ trong tổng số _TOTAL_ bản ghi",
                    infoEmpty: "Hiển thị 0 đến 0 trong tổng số 0 bản ghi",
                    infoFiltered: "(lọc từ _MAX_ bản ghi)",
                    infoPostFix: "",
                    loadingRecords: "Đang tải...",
                    zeroRecords: "Không tìm thấy dữ liệu",
                    emptyTable: "Không có dữ liệu trong bảng",
                    paginate: {
                        first: "Đầu",
                        previous: "Trước",
                        next: "Tiếp",
                        last: "Cuối"
                    }
                }
            });
        });
    </script>
@endpush

@include('layouts/parts/footer')