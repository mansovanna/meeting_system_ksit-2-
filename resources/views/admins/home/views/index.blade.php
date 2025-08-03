@extends('layouts.admin')

@section('title', 'Admin || Dashboard')

@section('contents')
    <div class="w-full h-screen flex row justify-end bg-slate-50 overflow-auto">
        {{-- Block side bar --}}
        @component('components.sidebar')
        @endcomponent
        {{--  --}}

        {{-- Block Navbar or Header bar --}}
        @component('components.navbar')
        @endcomponent


        {{-- Popup form create meetings --}}
        @component('components.form_create_meetings')
            {{--  --}}
        @endcomponent
        {{--  --}}
        <main class="max-lg:ml-0 max-lg:mt-18 mt-18 ml-[15rem] w-full max-w-[70.5rem] max-lg:max-w-[100%] p-3 pb-0 ">
            <div class="w-full  bg-white p-4  rounded shadow font-noto-serif-khmer">
                <div class="w-full pb-4 flex justify-between items-center ">
                    <h2 class="text-xl font-semibold text-blue-500">កាលវិភាគការប្រជុំ</h2>

                    <a href="{{ route('admin.meeting.create') }}"
                        class="py-2 px-3 bg-blue-500 hover:bg-blue-400 active:bg-blue-500 cursor-pointer text-white rounded flex justify-center items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M13 6a1 1 0 1 0-2 0v5H6a1 1 0 1 0 0 2h5v5a1 1 0 1 0 2 0v-5h5a1 1 0 1 0 0-2h-5z" />
                        </svg>
                        <span>បន្ថែមការប្រជុំ</span>
                    </a>
                </div>
                <hr class="text-slate-400 pb-4">
                <div class="w-auto overflow-x-auto">
                    <table class="w-full table-auto border-collapse text-left font-noto-serif-khmer text-nowrap ">
                        <thead class="bg-blue-400 text-white ">
                            <tr class="">
                                <th class="px-4 py-2 border-b">ID</th>
                                <th class="px-4 py-2 border-b">កាលបរិច្ឆេទ</th>
                                <th class="px-4 py-2 border-b">ម៉ោង</th>
                                <th class="px-4 py-2 border-b">ចំណងជើង</th>
                                <th class="px-4 py-2 border-b  w-full">អំពីការប្រជុំ</th>
                                <th class="px-4 py-2 border-b">ទីតាំងប្រជុំ</th>
                                <th class="px-4 py-2 border-b">អង្គភាពចូលរូម</th>
                                <th class="px-4 py-2 border-b">ស្ថានភាព</th>
                                <th class="px-4 py-2 border-b text-center">សកម្មភាព</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($meetings as $index => $meeting)
                                <tr class="hover:bg-gray-50 text-sm">
                                    <td class="px-4 py-2 border-b border-slate-200">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 border-b border-slate-200 font-poppins">
                                        {{ $meeting->start_date ?? 'N/A' }} - {{ $meeting->end_date ?? 'N/A' }}</td>
                                    <td class="px-4 py-2 border-b border-slate-200 font-poppins text-nowrap">
                                        {{ \Carbon\Carbon::parse($meeting->start_time)->format('h:i A') }} -
                                        {{ \Carbon\Carbon::parse($meeting->end_time)->format('h:i A') }}
                                    </td>

                                    <td class="px-4 py-2 border-b border-slate-200  w-full max-w-lg">
                                        {{ $meeting->title }}</td>
                                    <td class="px-4 py-2 border-b border-slate-200   max-w-[50rem]">{{ $meeting->body }}
                                    </td>


                                    <td class="px-4 py-2 border-b border-slate-200">
                                        {{ App\Models\LocalMeeting::findOr($meeting->local_id)->title }}</td>
                                    <td class="px-4 py-2 border-b border-slate-200 text-wrap">
                                        @forelse ($meeting->members as $mems)
                                            <span class="text-nowrap">{{ $mems->title }}</span>
                                        @empty
                                            <span>មិនមានទិន្នន័យទេ</span>
                                        @endforelse
                                    </td>
                                    <td class="px-4 py-2 border-b border-slate-200">
                                        {{-- {{ $meeting->status }} --}}
                                        @if ($meeting->status == 'pending')
                                            <span
                                                class="inline-block px-2 py-1 relative text-xs bg-yellow-100 text-yellow-500 rounded-full border border-yellow-500">
                                                <span>កំពុងរងចាំ</span>
                                                <div class="size-3 rounded-full absolute -top-1 -right-1">
                                                    <span
                                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-yellow-400 opacity-75"></span>
                                                    <span
                                                        class="relative inline-flex size-3 rounded-full bg-yellow-500"></span>
                                                </div>
                                            </span>
                                        @elseif ($meeting->status == 'completed')
                                            <span
                                                class="inline-block px-2 py-1 relative text-xs bg-green-100 text-green-700 rounded-full border border-green-500">
                                                <span>រួចរាល់</span>
                                                <div class="size-3 rounded-full absolute -top-1 -right-1">
                                                    <span
                                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-green-400 opacity-75"></span>
                                                    <span
                                                        class="relative inline-flex size-3 rounded-full bg-green-500"></span>
                                                </div>
                                            </span>
                                        @elseif ($meeting->status == 'ongoing')
                                            <span
                                                class="inline-block px-2 py-1 relative text-xs bg-blue-100 text-blue-700 rounded-full border border-blue-500">
                                                <span>កំពុងដំណើរការ</span>
                                                <div class="size-3 rounded-full absolute -top-1 -right-1">
                                                    <span
                                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                                                    <span
                                                        class="relative inline-flex size-3 rounded-full bg-blue-500"></span>
                                                </div>
                                            </span>
                                        @else
                                            <span
                                                class="inline-block px-2 py-1 relative text-xs bg-red-100 text-red-700 rounded-full border border-red-500">
                                                <span>បានបោះបង់</span>
                                                <div class="size-3 rounded-full absolute -top-1 -right-1">
                                                    <span
                                                        class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span>
                                                    <span
                                                        class="relative inline-flex size-3 rounded-full bg-red-500"></span>
                                                </div>
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 border-b border-slate-200">
                                        <div class="flex justify-center items-center gap-2">
                                            {{-- status update --}}
                                            <form action="{{ route('admin.meeting.status', $meeting->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" id="status" onchange="this.form.submit()"
                                                    class="w-28 px-2 py-1 rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200">
                                                    <option value="pending"
                                                        {{ $meeting->status === 'pending' ? 'selected' : '' }}>រងចាំ
                                                    </option>
                                                    <option value="ongoing"
                                                        {{ $meeting->status === 'ongoing' ? 'selected' : '' }}>
                                                        កំពុងដំណើរការ</option>
                                                    <option value="completed"
                                                        {{ $meeting->status === 'completed' ? 'selected' : '' }}>រួចរាល់
                                                    </option>
                                                    <option value="cancelled"
                                                        {{ $meeting->status === 'cancelled' ? 'selected' : '' }}>បានបោះបង់
                                                    </option>
                                                </select>
                                            </form>

                                            {{-- End status update --}}

                                            <a href="{{ route('admin.meeting.edit', 1) }}"
                                                class="p-1 text-white rounded-full bg-blue-500 flex justify-center items-center cursor-pointer hover:bg-blue-400 active:bg-blue-500">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    viewBox="0 0 24 24">
                                                    <g fill="none" stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2">
                                                        <path d="M7 7H6a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h9a2 2 0 0 0 2-2v-1" />
                                                        <path
                                                            d="M20.385 6.585a2.1 2.1 0 0 0-2.97-2.97L9 12v3h3zM16 5l3 3" />
                                                    </g>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.meeting.destroy', 1) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class=" text-white rounded-full bg-red-500 p-1 flex justify-center items-center cursor-pointer hover:bg-red-400 active:bg-red-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                        viewBox="0 0 24 24">
                                                        <path fill="currentColor"
                                                            d="M7.616 20q-.667 0-1.141-.475T6 18.386V6h-.5q-.213 0-.356-.144T5 5.499t.144-.356T5.5 5H9q0-.31.23-.54t.54-.23h4.46q.31 0 .54.23T15 5h3.5q.213 0 .356.144t.144.357t-.144.356T18.5 6H18v12.385q0 .666-.475 1.14t-1.14.475zM17 6H7v12.385q0 .269.173.442t.443.173h8.769q.269 0 .442-.173t.173-.442zm-6.692 11q.213 0 .357-.144t.143-.356v-8q0-.213-.144-.356T10.307 8t-.356.144t-.143.356v8q0 .213.144.356q.144.144.356.144m3.385 0q.213 0 .356-.144t.143-.356v-8q0-.213-.144-.356Q13.904 8 13.692 8q-.213 0-.357.144t-.143.356v8q0 .213.144.356t.357.144M7 6v13z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center px-4 py-4 text-gray-400">

                                        <div class="flex justify-center items-center gap-2">
                                            <p>មិនមានទិន្នន័យទេ!</p>
                                            <svg class=" text-amber-500" xmlns="http://www.w3.org/2000/svg" width="24"
                                                height="24" viewBox="0 0 24 24">
                                                <g fill="none">
                                                    <path fill="currentColor"
                                                        d="M21 7c0 2.21-4.03 4-9 4S3 9.21 3 7s4.03-4 9-4s9 1.79 9 4" />
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="M21 7c0 2.21-4.03 4-9 4S3 9.21 3 7m18 0c0-2.21-4.03-4-9-4S3 4.79 3 7m18 0v5M3 7v5m18 0c0 2.21-4.03 4-9 4s-9-1.79-9-4m18 0v5c0 2.21-4.03 4-9 4s-9-1.79-9-4v-5" />
                                                </g>
                                            </svg>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse



                            <!-- ត្រួតពិនិត្យ row ផ្សេងៗនៅទីនេះ -->
                        </tbody>
                    </table>
                </div>


                {{-- Block Pag... --}}

                {{-- Pagination --}}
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
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 512 512">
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
                                        <path fill="none" stroke="currentColor" stroke-linejoin="round"
                                            stroke-width="32"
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
                                        <path fill="none" stroke="currentColor" stroke-linejoin="round"
                                            stroke-width="32"
                                            d="M448 256L272 88v96C103.57 184 64 304.77 64 424c48.61-62.24 91.6-96 208-96v96Z" />
                                    </svg>
                                </div>
                            </a>
                        @else
                            <span class="p-0.5 border border-slate-300 rounded-md text-gray-300 cursor-not-allowed ">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 512 512">
                                    <path fill="none" stroke="currentColor" stroke-linejoin="round" stroke-width="32"
                                        d="M448 256L272 88v96C103.57 184 64 304.77 64 424c48.61-62.24 91.6-96 208-96v96Z" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>

            </div>
            <span class=" p-0.5"></span>

        </main>

    </div>
@endsection
