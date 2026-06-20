@props(['paginator', 'perPage' => 10])

<div class="px-6 py-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
    <div class="flex items-center gap-2 text-xs text-gray-500">
        <span>Tampilkan</span>
        <form method="GET" style="display: contents">
            @foreach(request()->except('per_page', 'page') as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            <select name="per_page" onchange="this.form.submit()"
                    class="pl-2 pr-6 py-1 border border-gray-200 rounded text-xs text-gray-700 focus:outline-none focus:ring-1 focus:ring-blue-500 bg-white cursor-pointer">
                @foreach([10, 25, 50, 100] as $opt)
                    <option value="{{ $opt }}" {{ $perPage == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
        </form>
        <span>per halaman</span>
        <span class="text-gray-200 select-none">|</span>
        <span>{{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} dari {{ $paginator->total() }}</span>
    </div>

    @if ($paginator->lastPage() > 1)
        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-2.5 py-1 text-xs text-gray-300 border border-gray-100 rounded cursor-default">&#8249;</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                   class="px-2.5 py-1 text-xs text-gray-600 border border-gray-200 rounded hover:bg-gray-50 transition-colors">&#8249;</a>
            @endif

            @php
                $start = max(1, $paginator->currentPage() - 2);
                $end   = min($paginator->lastPage(), $paginator->currentPage() + 2);
            @endphp

            @for ($p = $start; $p <= $end; $p++)
                @if ($p === $paginator->currentPage())
                    <span class="px-2.5 py-1 text-xs font-semibold bg-blue-700 text-white rounded">{{ $p }}</span>
                @else
                    <a href="{{ $paginator->url($p) }}"
                       class="px-2.5 py-1 text-xs text-gray-600 border border-gray-200 rounded hover:bg-gray-50 transition-colors">{{ $p }}</a>
                @endif
            @endfor

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                   class="px-2.5 py-1 text-xs text-gray-600 border border-gray-200 rounded hover:bg-gray-50 transition-colors">&#8250;</a>
            @else
                <span class="px-2.5 py-1 text-xs text-gray-300 border border-gray-100 rounded cursor-default">&#8250;</span>
            @endif
        </div>
    @endif
</div>
