<x-filament-panels::page.simple>
    <style>
        /* Override Filament simple layout & Tailwind Forms defaults */
        .fi-simple-layout {
            background: linear-gradient(135deg, #FFF0F3 0%, #FBF9FA 52%, rgba(255, 214, 224, 0.55) 100%) !important;
            position: relative;
            overflow: hidden;
            font-family: 'Poppins', sans-serif !important;
        }
        .fi-simple-main {
            max-width: 480px !important;
            width: 100% !important;
            background: transparent !important;
            box-shadow: none !important;
            border: none !important;
            padding: 1rem !important;
            --tw-ring-shadow: 0 0 #0000 !important;
        }
        .fi-simple-header {
            display: none !important;
        }

        /* Frosted Pink Blush Login Card */
        .kp-login-card {
            position: relative;
            z-index: 10;
            width: 100%;
            border-radius: 32px !important;
            padding: 2.25rem !important;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            border: 1.5px solid rgba(255, 255, 255, 0.9);
            background: linear-gradient(145deg, rgba(255, 214, 224, 0.92) 0%, rgba(255, 240, 243, 0.96) 55%, rgba(255, 214, 224, 0.85) 100%);
            backdrop-filter: blur(14px);
            box-shadow: 0 24px 54px -14px rgba(24, 24, 34, 0.14);
            font-family: 'Poppins', sans-serif;
        }

        /* Pill Input Container */
        .kp-input-pill {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            border-radius: 9999px !important;
            background-color: rgba(255, 255, 255, 0.78);
            border: 1.5px solid #FFFFFF;
            padding: 0.4rem 0.5rem 0.4rem 0.4rem;
            box-shadow: 0 4px 14px rgba(24, 24, 34, 0.04);
            transition: background-color 150ms ease, box-shadow 150ms ease;
        }
        .kp-input-pill:focus-within {
            background-color: #FFFFFF;
            box-shadow: 0 0 0 2.5px #FF8FAB, 0 8px 20px rgba(255, 143, 171, 0.18);
        }

        /* Strip ALL Tailwind Forms / Browser borders from inner inputs */
        .kp-input-pill input.kp-clean-input {
            flex: 1 1 0%;
            min-width: 0;
            background: transparent !important;
            border: none !important;
            outline: none !important;
            box-shadow: none !important;
            --tw-ring-shadow: 0 0 #0000 !important;
            padding: 0.45rem 0.5rem !important;
            font-family: 'Poppins', sans-serif !important;
            font-size: 0.875rem !important;
            font-weight: 500 !important;
            color: #181822 !important;
        }
        .kp-input-pill input.kp-clean-input::placeholder {
            color: #8A7A82 !important;
        }

        .kp-input-icon-badge {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 9999px;
            background-color: #FFFFFF;
            color: #181822;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(24, 24, 34, 0.06);
        }

        .kp-toggle-btn {
            border-radius: 9999px;
            background-color: #FFFFFF;
            color: #181822;
            padding: 0.35rem 0.9rem;
            font-size: 0.75rem;
            font-weight: 600;
            border: none;
            box-shadow: 0 2px 8px rgba(24, 24, 34, 0.05);
            cursor: pointer;
            transition: background-color 150ms ease;
            flex-shrink: 0;
        }
        .kp-toggle-btn:hover {
            background-color: #FFF0F3;
        }

        .kp-submit-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border-radius: 9999px;
            background-color: #181822;
            color: #FFFFFF;
            padding: 0.4rem 0.4rem 0.4rem 1.15rem;
            border: none;
            cursor: pointer;
            box-shadow: 0 10px 24px -6px rgba(24, 24, 34, 0.35);
            transition: transform 150ms ease, background-color 150ms ease;
            flex-shrink: 0;
        }
        .kp-submit-btn:hover {
            transform: scale(1.04);
            background-color: #262636;
        }
    </style>

    {{-- Ambient Pink Blush Orbs --}}
    <div class="pointer-events-none fixed -top-24 -left-24 w-96 h-96 rounded-full opacity-60 blur-3xl" style="background: #FFD6E0;" aria-hidden="true"></div>
    <div class="pointer-events-none fixed -bottom-24 right-12 w-96 h-96 rounded-full opacity-30 blur-3xl" style="background: #FF8FAB;" aria-hidden="true"></div>

    <div x-data="{ showPassword: false }" class="kp-login-card">
        {{-- Top Bar --}}
        <div class="flex items-center justify-between gap-2 text-xs font-semibold" style="color: rgba(24, 24, 34, 0.72);">
            <span>Kader+ Portal</span>
            <span>Admin &amp; Kader</span>
        </div>

        {{-- Heading + Brand Pill --}}
        <div class="flex items-center justify-between gap-4">
            <h1 class="text-3xl font-bold tracking-tight" style="color: #181822;">
                Masuk
            </h1>
            <div class="inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5" style="border-color: rgba(24, 24, 34, 0.14); background: rgba(255, 255, 255, 0.72);">
                <img src="{{ asset('images/logo-kader-plus.png') }}" alt="Logo Kader+" class="w-5 h-5 object-contain">
                <span class="text-sm font-bold" style="color: #181822;">Kader+</span>
            </div>
        </div>

        {{-- Login Form wired to Filament Livewire --}}
        <form wire:submit="authenticate" class="flex flex-col gap-4">
            {{-- Email Input Pill --}}
            <div>
                <div class="kp-input-pill">
                    <div class="kp-input-icon-badge">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">alternate_email</span>
                    </div>
                    <label for="data.email" class="sr-only">Email</label>
                    <input
                        id="data.email"
                        type="email"
                        wire:model="data.email"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="email atau username"
                        class="kp-clean-input"
                    />
                </div>
                @error('data.email')
                    <p class="mt-1.5 px-3 text-xs font-semibold text-[#FF6B6B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Input Pill --}}
            <div>
                <div class="kp-input-pill">
                    <div class="kp-input-icon-badge">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">key</span>
                    </div>
                    <label for="data.password" class="sr-only">Kata Sandi</label>
                    <input
                        id="data.password"
                        :type="showPassword ? 'text' : 'password'"
                        wire:model="data.password"
                        required
                        autocomplete="current-password"
                        placeholder="kata sandi"
                        class="kp-clean-input"
                    />
                    <button
                        type="button"
                        @click="showPassword = !showPassword"
                        class="kp-toggle-btn"
                    >
                        <span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span>
                    </button>
                </div>
                @error('data.password')
                    <p class="mt-1.5 px-3 text-xs font-semibold text-[#FF6B6B]">{{ $message }}</p>
                @enderror
            </div>

            {{-- Remember me --}}
            <label class="inline-flex items-center gap-2 px-2 cursor-pointer select-none">
                <input type="checkbox" wire:model="data.remember" class="rounded-md border-[#EFE9EC] text-[#181822] focus:ring-[#FF8FAB]">
                <span class="text-xs font-semibold" style="color: rgba(24, 24, 34, 0.78);">Ingat saya</span>
            </label>

            {{-- Helper Copy + Signature Pill-Arrow Submit Button --}}
            <div class="flex items-center justify-between gap-4 pt-1">
                <p class="text-xs font-medium max-w-[220px] leading-relaxed" style="color: rgba(24, 24, 34, 0.8);">
                    Monitoring Posyandu Ibu Hamil, Balita &amp; Lansia lebih mudah dan ceria.
                </p>

                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    class="kp-submit-btn"
                >
                    <span class="text-xs font-bold" wire:loading.remove wire:target="authenticate">Masuk</span>
                    <span class="text-xs font-bold" wire:loading wire:target="authenticate">Memproses...</span>
                    <span class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #181822; border: 1px solid rgba(255, 255, 255, 0.25);">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">chevron_right</span>
                    </span>
                </button>
            </div>

            <div class="pt-2 text-center border-t" style="border-color: rgba(24, 24, 34, 0.08);">
                <a href="{{ route('kebijakan-privasi') }}" class="text-xs font-semibold hover:underline" style="color: rgba(24, 24, 34, 0.72);">
                    Kebijakan Privasi KADER+
                </a>
            </div>
        </form>

        <div class="pt-1 text-center">
            <a href="{{ route('kebijakan-privasi') }}" class="text-xs font-semibold underline decoration-[#181822]/30 hover:decoration-[#181822]" style="color: rgba(24, 24, 34, 0.72);">
                Kebijakan Privasi
            </a>
        </div>
    </div>
</x-filament-panels::page.simple>
