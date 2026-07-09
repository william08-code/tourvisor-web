<a
    href="{{ url('/accommodations/' . $item->slug) }}"
    class="relative min-w-[290px] max-w-[290px] h-[305px] shrink-0 bg-white rounded-[30px] border overflow-hidden flex flex-col"
>

    {{-- IMAGE --}}
    <div class="h-[180px] w-full shrink-0">
        <img
            src="{{ asset(optional($item->foto->first())->filename) }}"
            alt="{{ $item->nama_akomodasi }}"
            class="w-full h-full object-cover"
        >
    </div>

    {{-- CONTENT --}}
    <div class="p-5">

        {{-- TITLE --}}
        <h3 class="text-[18px] font-medium leading-[24px] mb-3 clamp-2">
            {{ $item->nama_akomodasi }}
        </h3>

        {{-- RATING --}}
        <div class="flex items-center gap-2 text-sm text-gray-600">
            <div class="flex gap-1">
                @php
                    $rating = round($item->ulasan->avg('rating'));
                @endphp

                @for ($i = 1; $i <= 5; $i++)
                    <img
                        src="{{ asset('assets/' . ($i <= $rating ? 'star.png' : 'gray-star.png')) }}"
                        class="w-4 h-4"
                    >
                @endfor
            </div>

            <span>
                {{ number_format($item->ulasan->avg('rating') ?? 0, 1) }}
                ({{ $item->ulasan->count() }} reviews)
            </span>
        </div>

    </div>
</a>
