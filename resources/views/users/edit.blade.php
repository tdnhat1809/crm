@include('layouts/parts/header')
@include('layouts/parts/sidebar')

<div class="content-wrapper-premium fade-in-up">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-3 mb-6">
            <a href="{{ route('users.list') }}" class="text-secondary hover:text-white transition-colors"><i class="fas fa-arrow-left text-lg"></i></a>
            <h2 class="text-2xl font-bold font-heading text-white">Chỉnh sửa nhân sự</h2>
        </div>

        <div class="glass-panel p-6">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                @include('users.form')
                
                <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-white/5">
                    <a href="{{ route('users.list') }}" class="px-5 py-2.5 bg-white/5 border border-white/10 rounded-lg text-xs text-secondary hover:text-white transition-colors">Hủy</a>
                    <button type="submit" class="px-5 py-2.5 bg-[#00e5ff] hover:bg-[#00b8cc] text-xs text-[#0b0c10] font-bold rounded-lg transition-all shadow-[0_0_10px_rgba(0,229,255,0.2)]">Cập nhật</button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('layouts/parts/footer')
