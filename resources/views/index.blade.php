@extends('layouts.admin')

@section('title', 'View Calenders')

@section('contents')
    <div class="w-full min-h-screen relative bg-slate-100 ">
        <header class="w-full  bg-green-500 fixed top-0 left-0 shadow-lg  z-50">
            @component('components.header')
            @endcomponent
        </header>

        <main class="mt-[7rem] max-md:mt-[8.5rem] w-full flex justify-center p-4">
            <div class="w-full  bg-white shadow rounded p-4">
                <div class="w-full overflow-x-auto">
                    <table class="w-full table-fixed border-collapse text-left font-noto-serif-khmer text-sm">
                        <thead class="bg-blue-400 text-white">
                            <tr>
                                <th class="w-10 px-4 py-2 border-b font-poppins">ID</th>
                                <th class="w-48 px-2 py-2 border-b">កាលបរិច្ឆេទ</th>
                                <th class="w-40 px-2 py-2 border-b">ម៉ោង</th>
                                <th class="w-60 px-2 py-2 border-b">ចំណងជើង</th>
                                <th class="w-80 px-2 py-2 border-b">អំពីការប្រជុំ</th>
                                <th class="w-64 px-2 py-2 border-b">ទីកន្លែងប្រជុំ</th>
                                <th class="w-80 px-2 py-2 border-b">អង្គភាពចូលរូម</th>
                                <th class="w-48 px-2 py-2 border-b">ស្ថានភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($meetings as $index => $meeting)
                                <tr class="hover:bg-gray-50 text-sm">
                                    <td class="px-4 py-2 border-b border-slate-200">{{ $index + 1 }}</td>

                                    <td class="px-2 py-2 border-b border-slate-200 font-poppins whitespace-nowrap">
                                        {{ $meeting->start_date }} - {{ $meeting->end_date }}
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 font-poppins whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($meeting->start_time)->format('h:i A') }} -
                                        {{ \Carbon\Carbon::parse($meeting->end_time)->format('h:i A') }}
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 break-words">
                                        <p class="line-clamp-2">{{ $meeting->title }}</p>
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 break-words">
                                        <p class="line-clamp-3">{{ $meeting->body }}</p>
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 font-poppins whitespace-nowrap">
                                        {{ App\Models\LocalMeeting::find($meeting->local_id)->title ?? 'N/A' }}
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 break-words">
                                        @forelse ($meeting->members as $mems)
                                            <span class="inline-block">{{ $mems->title }}</span>
                                        @empty
                                            <span>មិនមានទិន្នន័យទេ</span>
                                        @endforelse
                                    </td>

                                    <td class="px-2 py-2 border-b border-slate-200 whitespace-nowrap">
                                        @if ($meeting->status == 'pending')
                                            <x-badge color="yellow" text="កំពុងរងចាំ" />
                                        @elseif ($meeting->status == 'completed')
                                            <x-badge color="green" text="រួចរាល់" />
                                        @elseif ($meeting->status == 'ongoing')
                                            <x-badge color="blue" text="កំពុងដំណើរការ" />
                                        @else
                                            <x-badge color="red" text="បានបោះបង់" />
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-red-500">មិនទាន់មានទិន្នន័យ🙏</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>



                {{-- Block Pag... --}}

                {{-- Pagination --}}
                {{-- @if ($meetings->hasPages())

                @endif --}}
                <div class="flex justify-between items-center mt-4 max-md:flex-col max-md:items-start gap-4">
                    {{-- Page count and per page selector --}}
                    <div class="flex flex-row items-center gap-6 font-noto-serif-khmer text-slate-400">
                        <div class="flex justify-start items-center gap-1.5">
                            <p>ទំព័រ</p>
                            <div class="font-poppins text-sm  rounded">
                                {{ $meetings->currentPage() }} / {{ $meetings->lastPage() }}
                            </div>
                        </div>

                        <form method="GET" action="{{ url()->current() }}" class="flex items-center gap-1">
                            <p>ចំនួនជួរ</p>
                            <input type="number" name="per_page"
                                class="w-20 px-3 py-0.5 border rounded focus:border-blue-400 focus:outline-blue-300 font-poppins"
                                value="{{ request('per_page', 10) }}" min="1" onchange="this.form.submit()">
                        </form>
                    </div>

                    {{-- Pagination links --}}
                    <div class="flex items-center gap-2">
                        {{-- Previous page --}}
                        @if ($meetings->onFirstPage())
                            <span class="p-0.5 border border-slate-300 rounded-md text-gray-300 cursor-not-allowed">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                                    <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"
                                        d="M240 424v-96c116.4 0 159.39 33.76 208 96c0-119.23-39.57-240-208-240V88L64 256Z" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $meetings->previousPageUrl() . '&per_page=' . request('per_page', 10) }}">
                                <div
                                    class="p-0.5 border border-slate-300 rounded-md hover:bg-blue-400/15 hover:text-blue-400 cursor-pointer">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 512 512">
                                        <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"
                                            d="M240 424v-96c116.4 0 159.39 33.76 208 96c0-119.23-39.57-240-208-240V88L64 256Z" />
                                    </svg>
                                </div>
                            </a>
                        @endif

                        {{-- Page numbers --}}
                        @foreach ($meetings->getUrlRange(1, $meetings->lastPage()) as $page => $url)
                            <a href="{{ $url . '&per_page=' . request('per_page', 10) }}">
                                <div
                                    class="p-0.5 border border-slate-300 rounded-md hover:bg-blue-400/15 hover:text-blue-400 cursor-pointer">
                                    <p
                                        class="size-6 text-center rounded {{ $meetings->currentPage() == $page ? 'bg-blue-400 text-white' : '' }}">
                                        {{ $page }}
                                    </p>
                                </div>
                            </a>
                        @endforeach

                        {{-- Next page --}}
                        @if ($meetings->hasMorePages())
                            <a href="{{ $meetings->nextPageUrl() . '&per_page=' . request('per_page', 10) }}">
                                <div
                                    class="p-0.5 border border-slate-300 rounded-md hover:bg-blue-400/15 hover:text-blue-400 cursor-pointer ">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 512 512">
                                        <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"
                                            d="M448 256L272 88v96C103.57 184 64 304.77 64 424c48.61-62.24 91.6-96 208-96v96Z" />
                                    </svg>
                                </div>
                            </a>
                        @else
                            <span class="p-0.5 border border-slate-300 rounded-md text-gray-300 cursor-not-allowed ">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                                    <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"
                                        d="M448 256L272 88v96C103.57 184 64 304.77 64 424c48.61-62.24 91.6-96 208-96v96Z" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>

            </div>
        </main>

    </div>
@endsection
