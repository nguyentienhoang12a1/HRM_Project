@if (session('success_message') || session('success') || session('status'))
    <div id="global-toast-success" class="fixed bottom-5 right-5 z-50 max-w-md bg-emerald-600 text-white px-4 py-3 rounded-xl shadow-lg flex items-center gap-3">
        <span class="material-symbols-outlined text-[20px]">check_circle</span>
        <span class="text-sm font-medium">{{ session('success_message') ?? session('success') ?? session('status') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="ml-2 text-white/80 hover:text-white">&times;</button>
    </div>
    <script>
        setTimeout(() => document.getElementById('global-toast-success')?.remove(), 6000);
    </script>
@endif
