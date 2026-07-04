@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold font-heading text-white">Quản lý Cơ cấu Tổ chức</h1>
        <p class="text-sm text-secondary mt-1">Cấu hình các bộ phận, chức danh, phân quyền tài khoản và đội nhóm nhân sự.</p>
    </div>

    <!-- Alert status -->
    @if(session('success'))
        <div class="p-4 bg-[#39ff14]/10 border border-[#39ff14]/20 text-[#39ff14] text-xs rounded-lg mb-6 flex items-center gap-2">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        
        <!-- Parts Card (Bộ phận) -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-white mb-4"><i class="fas fa-sitemap mr-2 text-[#00e5ff]"></i> Bộ phận phòng ban</h2>
                <ul class="flex flex-col gap-2 max-h-40 overflow-y-auto mb-6">
                    @forelse ($parts as $p)
                        <li class="px-4 py-2 bg-white/5 border border-white/5 rounded-lg text-xs flex justify-between text-white">
                            <span>{{ $p->name }}</span>
                            <span class="text-secondary font-mono">ID: #{{ $p->id }}</span>
                        </li>
                    @empty
                        <li class="text-center py-4 text-secondary text-xs">Chưa có bộ phận nào.</li>
                    @endforelse
                </ul>
            </div>
            <form action="{{ route('config.parts.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="name" class="premium-input text-xs flex-grow" placeholder="Tên bộ phận mới..." required>
                <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Thêm</button>
            </form>
        </div>

        <!-- Positions Card (Vị trí) -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-white mb-4"><i class="fas fa-id-card-alt mr-2 text-[#00e5ff]"></i> Vị trí / Chức danh</h2>
                <ul class="flex flex-col gap-2 max-h-40 overflow-y-auto mb-6">
                    @forelse ($positions as $pos)
                        <li class="px-4 py-2 bg-white/5 border border-white/5 rounded-lg text-xs flex justify-between text-white">
                            <span>{{ $pos->name }}</span>
                            <span class="text-secondary font-mono">ID: #{{ $pos->id }}</span>
                        </li>
                    @empty
                        <li class="text-center py-4 text-secondary text-xs">Chưa có vị trí nào.</li>
                    @endforelse
                </ul>
            </div>
            <form action="{{ route('config.positions.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="name" class="premium-input text-xs flex-grow" placeholder="Tên vị trí mới..." required>
                <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Thêm</button>
            </form>
        </div>

        <!-- Teams Card (Đội nhóm) -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-white mb-4"><i class="fas fa-users mr-2 text-[#00e5ff]"></i> Đội nhóm</h2>
                <ul class="flex flex-col gap-2 max-h-40 overflow-y-auto mb-6">
                    @forelse ($teams as $t)
                        <li class="px-4 py-2 bg-white/5 border border-white/5 rounded-lg text-xs flex justify-between text-white">
                            <span>{{ $t->name }}</span>
                            <span class="text-secondary font-mono">ID: #{{ $t->id }}</span>
                        </li>
                    @empty
                        <li class="text-center py-4 text-secondary text-xs">Chưa có đội nhóm nào.</li>
                    @endforelse
                </ul>
            </div>
            <form action="{{ route('config.teams.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="name" class="premium-input text-xs flex-grow" placeholder="Tên đội nhóm mới..." required>
                <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Thêm</button>
            </form>
        </div>

        <!-- Roles Card (Loại tài khoản) -->
        <div class="glass-panel p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-lg font-bold text-white mb-4"><i class="fas fa-user-shield mr-2 text-[#00e5ff]"></i> Phân quyền / Vai trò</h2>
                <ul class="flex flex-col gap-2 max-h-40 overflow-y-auto mb-6">
                    @forelse ($roles as $r)
                        <li class="px-4 py-2 bg-white/5 border border-white/5 rounded-lg text-xs flex justify-between text-white">
                            <span>{{ $r->name }}</span>
                            <span class="text-secondary font-mono">ID: #{{ $r->id }}</span>
                        </li>
                    @empty
                        <li class="text-center py-4 text-secondary text-xs">Chưa có phân quyền nào.</li>
                    @endforelse
                </ul>
            </div>
            <form action="{{ route('config.roles.store') }}" method="POST" class="flex gap-2">
                @csrf
                <input type="text" name="name" class="premium-input text-xs flex-grow" placeholder="Tên vai trò mới..." required>
                <button type="submit" class="px-4 py-2 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-colors">Thêm</button>
            </form>
        </div>

    </div>
</div>

@include('layouts/parts/footer')
