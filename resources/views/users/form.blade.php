<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Họ tên</label>
        <input type="text" name="name" class="premium-input text-sm" value="{{ old('name', $user->name) }}" required>
        @error('name') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Email</label>
        <input type="email" name="email" class="premium-input text-sm" value="{{ old('email', $user->email) }}" required>
        @error('email') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Mật khẩu {{ $mode === 'edit' ? '(để trống nếu không đổi)' : '' }}</label>
        <input type="password" name="password" class="premium-input text-sm" value="" {{ $mode === 'create' ? 'required' : '' }} minlength="8">
        @error('password') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày sinh</label>
        <input type="date" name="birthday" class="premium-input text-sm" value="{{ old('birthday', $user->birthday ? date('Y-m-d', strtotime($user->birthday)) : '') }}">
        @error('birthday') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Giới tính</label>
        <select name="sex" class="premium-input text-sm" required>
            <option value="" class="bg-[#141823]">Chọn giới tính</option>
            @foreach($option['genders'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('sex', $user->sex) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('sex') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Bộ phận</label>
        <select name="part" class="premium-input text-sm">
            <option value="" class="bg-[#141823]">Chọn bộ phận</option>
            @foreach($option['part'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('part', $user->part_id) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('part') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Vị trí chức danh</label>
        <select name="position" class="premium-input text-sm">
            <option value="" class="bg-[#141823]">Chọn vị trí</option>
            @foreach($option['position'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('position', $user->position_id) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('position') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Hình thức làm việc</label>
        <select name="type_work" class="premium-input text-sm" required>
            <option value="" class="bg-[#141823]">Chọn hình thức</option>
            @foreach($option['type_work'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('type_work', $user->type_work) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('type_work') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Đội nhóm</label>
        <select name="team" class="premium-input text-sm">
            <option value="" class="bg-[#141823]">Chọn đội nhóm</option>
            @foreach($option['team'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('team', $user->team_id) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('team') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Số điện thoại</label>
        <input type="text" name="phone" class="premium-input text-sm" value="{{ old('phone', $user->phone) }}">
        @error('phone') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Địa chỉ liên hệ</label>
        <input type="text" name="address" class="premium-input text-sm" value="{{ old('address', $user->address) }}">
        @error('address') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Trạng thái nhân sự</label>
        <select name="status" class="premium-input text-sm" required>
            <option value="" class="bg-[#141823]">Chọn trạng thái</option>
            @foreach($option['status'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('status', $user->status) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('status') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày bắt đầu làm</label>
        <input type="date" name="start_day" class="premium-input text-sm" value="{{ old('start_day', $user->start_day ? date('Y-m-d', strtotime($user->start_day)) : '') }}">
        @error('start_day') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Ngày thôi việc</label>
        <input type="date" name="end_day" class="premium-input text-sm" value="{{ old('end_day', $user->end_day ? date('Y-m-d', strtotime($user->end_day)) : '') }}">
        @error('end_day') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>

    <div class="flex flex-col gap-2">
        <label class="text-xs font-semibold text-secondary uppercase tracking-wider">Phân quyền tài khoản</label>
        <select name="type_account" class="premium-input text-sm">
            <option value="" class="bg-[#141823]">Chọn phân quyền</option>
            @foreach($option['type_account'] as $item)
                <option value="{{ $item['id'] }}" {{ (string)$item['id'] === (string)old('type_account', $user->type_account_id) ? 'selected' : '' }} class="bg-[#141823]">
                    {{ $item['text'] }}
                </option>
            @endforeach
        </select>
        @error('type_account') <div class="text-[#ff3b30] text-[11px] mt-0.5"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</div> @enderror
    </div>
</div>