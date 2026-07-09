@extends('layouts.main')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">

    {{-- HERO IMAGE --}}
    <section class="mb-10">
        <div class="relative rounded-[30px] overflow-hidden">
            <img
                src="{{ asset('assets/' . ($destinasi->hero_image ?? 'placeholder.jpg')) }}"
                alt="{{ $destinasi->desa }}"
                class="w-full h-[500px] object-cover">
        </div>
    </section>

    <section id="results" class="mb-12">
        <h1 class="text-[36px] font-bold mb-4">
            {{ $destinasi->desa }}
        </h1>

        <p class="text-gray-600 max-w-3xl leading-relaxed">
            {{ $destinasi->deskripsi }}
        </p>
    </section>

    {{-- FILTER --}}
    <section class="mb-12">
        <h3 class="text-[24px] font-bold mb-4">
            Pick a category to filter your recs
        </h3>

        <form method="GET" class="flex gap-3 flex-wrap">

            {{-- Highest Rating --}}
            <a
                href="{{ request('sort') === 'rating_desc' ? url()->current() . '?' . http_build_query(request()->except('sort')) . '#results'
                : request()->fullUrlWithQuery(['sort' => 'rating_desc']) . '#results' }}" class="px-4 py-2 rounded-full border-[1.5px] text-sm transition
                {{ request('sort') === 'rating_desc' ? 'bg-black text-white' : 'hover:bg-black hover:text-white' }}">
                Highest rating
            </a>

            {{-- Hotels --}}
            <a
                href="{{ request('type') === 'Hotel' ? url()->current() . '?' . http_build_query(request()->except('type')) . '#results'
                : request()->fullUrlWithQuery(['type' => 'Hotel']) . '#results' }}" class="px-4 py-2 rounded-full border-[1.5px] text-sm transition
                {{ request('type') === 'Hotel' ? 'bg-black text-white' : 'hover:bg-black hover:text-white' }}">
                Hotels
            </a>

            {{-- Villa --}}
            <a
                href="{{ request('type') === 'Villa' ? url()->current() . '?' . http_build_query(request()->except('type')) . '#results'
                : request()->fullUrlWithQuery(['type' => 'Villa']) . '#results' }}" class="px-4 py-2 rounded-full border-[1.5px] text-sm transition
                {{ request('type') === 'Villa' ? 'bg-black text-white' : 'hover:bg-black hover:text-white' }}">
                Villa
            </a>

            {{-- Budget --}}
            <a
                href="{{ request('price') === 'budget' ? url()->current() . '?' . http_build_query(request()->except('price')) . '#results'
                : request()->fullUrlWithQuery(['price' => 'budget']) . '#results' }}" class="px-4 py-2 rounded-full border-[1.5px] text-sm transition
                {{ request('price') === 'budget' ? 'bg-black text-white' : 'hover:bg-black hover:text-white' }}">
                Budget
            </a>

            {{-- Luxury --}}
            <a
                href="{{ request('price') === 'luxury' ? url()->current() . '?' . http_build_query(request()->except('price')) . '#results' 
                : request()->fullUrlWithQuery(['price' => 'luxury']) . '#results' }}" class="px-4 py-2 rounded-full border-[1.5px] text-sm transition
                {{ request('price') === 'luxury' ? 'bg-black text-white' : 'hover:bg-black hover:text-white' }}">
                Luxury
            </a>

        </form>
    </section>


    {{-- ACCOMMODATIONS --}}
    <section class="mb-16">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-1">
            @forelse($akomodasi as $item)
            @include('partials.accommodation-card', ['item' => $item])
            @empty
            <p class="text-gray-500 col-span-full">
                No accommodations available on this filter.
            </p>
            @endforelse
        </div>
    </section>

    {{-- EXPLORE OTHER DESTINATIONS --}}
    <section>
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-[24px] font-semibold">
                Explore other destinations
            </h2>

            <a
                href="{{ route('destinations.index') }}"
                class="px-7 py-4 rounded-full border text-sm bg-black text-white transition hover:scale-103">
                See all destinations
            </a>
        </div>

        <div class="flex gap-8 overflow-x-auto no-scrollbar">
            @foreach($otherDestinations as $dest)
            <a
                href="{{ route('destinations.show', $dest->slug) }}"
                class="relative min-w-[288px] h-[240px] rounded-[20px] overflow-hidden">

                <img
                    src="{{ asset('assets/' . ($dest->hero_image ?? 'placeholder.jpg')) }}"
                    class="w-full h-full object-cover">

                <div class="absolute inset-0 bg-black/10 flex items-end p-3">
                    <span class="text-white font-semibold text-[26px]">
                        {{ $dest->desa }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>
    </section>

</div>
@endsection