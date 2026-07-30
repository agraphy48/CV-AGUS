@php
    use Filament\Support\Enums\MaxWidth;

    $livewire ??= null;
@endphp

<x-filament-panels::layout.base :livewire="$livewire">
    @props([
        'after' => null,
        'heading' => null,
        'subheading' => null,
    ])

    <style>
        .fi-simple-layout .fi-label { color: rgba(255,255,255,0.8) !important; }
        .fi-simple-layout .fi-input-wrap input,
        .fi-simple-layout .fi-input { background: rgba(255,255,255,0.05) !important; border-color: rgba(255,255,255,0.1) !important; color: #fff !important; }
        .fi-simple-layout .fi-input-wrap input::placeholder { color: rgba(255,255,255,0.4) !important; }
        .fi-simple-layout .fi-input-wrap input:focus { border-color: rgba(245,158,11,0.5) !important; box-shadow: 0 0 0 2px rgba(245,158,11,0.2) !important; }
        .fi-simple-layout .fi-btn[type="submit"] { background: linear-gradient(135deg, #f59e0b, #d97706) !important; color: #020617 !important; font-weight: 700 !important; box-shadow: 0 4px 14px rgba(245,158,11,0.25) !important; transition: all 0.2s ease !important; }
        .fi-simple-layout .fi-btn[type="submit"]:hover { background: linear-gradient(135deg, #fbbf24, #f59e0b) !important; box-shadow: 0 6px 20px rgba(245,158,11,0.35) !important; transform: translateY(-1px) !important; }
        .fi-simple-layout .fi-btn[type="submit"]:active { transform: translateY(0px) !important; }
        .fi-simple-layout a { color: #fbbf24 !important; }
        .fi-simple-layout a:hover { color: #fcd34d !important; }
        .fi-simple-layout .fi-checkbox-input { background: rgba(255,255,255,0.05) !important; border-color: rgba(255,255,255,0.2) !important; }
        .fi-simple-layout .fi-checkbox-input:checked { background-color: #f59e0b !important; border-color: #f59e0b !important; }
        .fi-simple-layout .fi-password-toggle { color: rgba(255,255,255,0.4) !important; }
        .fi-simple-layout .fi-password-toggle:hover { color: rgba(255,255,255,0.7) !important; }
    </style>

    <div class="fi-simple-layout relative flex min-h-screen flex-col items-center bg-slate-950 overflow-hidden">
        <!-- Decorative Orbs -->
        <div class="fixed pointer-events-none inset-0 overflow-hidden">
            <div class="absolute -top-40 -right-40 w-[30rem] h-[30rem] bg-amber-500/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-[25rem] h-[25rem] bg-amber-600/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-blue-500/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-48 h-48 bg-purple-500/5 rounded-full blur-3xl"></div>
        </div>

        @if (($hasTopbar ?? true) && filament()->auth()->check())
            <div
                class="absolute end-0 top-0 flex h-16 items-center gap-x-4 pe-4 md:pe-6 lg:pe-8"
            >
                @if (filament()->hasDatabaseNotifications())
                    @livewire(Filament\Livewire\DatabaseNotifications::class, [
                        'lazy' => filament()->hasLazyLoadedDatabaseNotifications()
                    ])
                @endif

                <x-filament-panels::user-menu />
            </div>
        @endif

        <div
            class="fi-simple-main-ctn relative z-10 flex w-full flex-grow items-center justify-center"
        >
            <main
                @class([
                    'fi-simple-main my-16 w-full bg-white/5 backdrop-blur-xl border border-white/10 px-6 py-12 shadow-2xl sm:rounded-2xl sm:px-12',
                    match ($maxWidth ??= (filament()->getSimplePageMaxContentWidth() ?? MaxWidth::Large)) {
                        MaxWidth::ExtraSmall, 'xs' => 'max-w-xs',
                        MaxWidth::Small, 'sm' => 'max-w-sm',
                        MaxWidth::Medium, 'md' => 'max-w-md',
                        MaxWidth::Large, 'lg' => 'max-w-lg',
                        MaxWidth::ExtraLarge, 'xl' => 'max-w-xl',
                        MaxWidth::TwoExtraLarge, '2xl' => 'max-w-2xl',
                        MaxWidth::ThreeExtraLarge, '3xl' => 'max-w-3xl',
                        MaxWidth::FourExtraLarge, '4xl' => 'max-w-4xl',
                        MaxWidth::FiveExtraLarge, '5xl' => 'max-w-5xl',
                        MaxWidth::SixExtraLarge, '6xl' => 'max-w-6xl',
                        MaxWidth::SevenExtraLarge, '7xl' => 'max-w-7xl',
                        MaxWidth::Full, 'full' => 'max-w-full',
                        MaxWidth::MinContent, 'min' => 'max-w-min',
                        MaxWidth::MaxContent, 'max' => 'max-w-max',
                        MaxWidth::FitContent, 'fit' => 'max-w-fit',
                        MaxWidth::Prose, 'prose' => 'max-w-prose',
                        MaxWidth::ScreenSmall, 'screen-sm' => 'max-w-screen-sm',
                        MaxWidth::ScreenMedium, 'screen-md' => 'max-w-screen-md',
                        MaxWidth::ScreenLarge, 'screen-lg' => 'max-w-screen-lg',
                        MaxWidth::ScreenExtraLarge, 'screen-xl' => 'max-w-screen-xl',
                        MaxWidth::ScreenTwoExtraLarge, 'screen-2xl' => 'max-w-screen-2xl',
                        default => $maxWidth,
                    },
                ])
            >
                {{ $slot }}
            </main>
        </div>

        {{ \Filament\Support\Facades\FilamentView::renderHook(\Filament\View\PanelsRenderHook::FOOTER, scopes: $livewire?->getRenderHookScopes()) }}
    </div>
</x-filament-panels::layout.base>
