@php
    $groupMeta = config("sakura_admin.tab_groups.{$group}", []);
    $tabs = \App\Services\AdminBadgeService::activeTabsFor($group);
@endphp

@if(!empty($tabs))
<div class="mb-6">
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-slate-800">{{ $groupMeta['title'] ?? ucfirst($group) }}</h1>
        @if(!empty($groupMeta['subtitle']))
            <p class="text-slate-500 text-sm mt-1">{{ $groupMeta['subtitle'] }}</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200">
        @foreach($tabs as $tab)
            @php
                $isActiveTab = false;
                foreach ($tab['match'] as $pattern) {
                    if (request()->routeIs($pattern)) {
                        $isActiveTab = true;
                        break;
                    }
                }
            @endphp
            <a href="{{ route($tab['route']) }}"
               class="px-4 py-2.5 text-sm font-medium rounded-t-lg border-b-2 transition-colors {{ $isActiveTab ? 'border-[#f4a6b7] bg-white text-slate-900 font-semibold' : 'border-transparent text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</div>
@endif
