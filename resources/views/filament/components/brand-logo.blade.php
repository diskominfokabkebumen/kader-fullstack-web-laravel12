<div class="flex items-center gap-2.5">
    <img
        src="{{ asset('images/logo-kader-plus.png') }}"
        alt="Logo Kader+"
        class="w-10 h-10 object-contain shrink-0"
    >
    <span
        class="font-bold text-lg tracking-tight text-white"
        style="font-family: 'Poppins', sans-serif;"
        x-show="$store.sidebar.isOpen"
    >
        Kader+
    </span>
</div>
