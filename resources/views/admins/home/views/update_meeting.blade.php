@extends('layouts.admin')

@section('title', 'Admin || Meetige Update')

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

        @php
            $error = [
                'title' => 'Error Title, No Required values!',
                'body' => 'Error Body, No Required values!',
                'start_date' => null,
                'end_date' => null,
                'start_time' => null,
                'end_time' => null,
                'location' => null,
                'members' => null,
            ];
        @endphp
        {{--  --}}
        <main class="max-lg:ml-0 max-lg:mt-18 mt-18 ml-[15rem] w-full p-3 ">
            <div class="w-full  bg-white p-4 rounded shadow font-noto-serif-khmer">
                <div class="w-full pb-4 flex justify-between items-center ">
                    <h2 class="text-xl font-semibold text-blue-500 max-lg:text-base text-left">ធ្វើបច្ចុប្បន្នភាពកាលវិភាគ
                    </h2>

                    <a href="{{ url()->previous() }}"
                        class="py-2 px-3 bg-red-500 hover:bg-red-400 active:bg-red-500 cursor-pointer text-white rounded flex justify-center items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m9 11l-4 4l4 4m-4-4h11a4 4 0 0 0 0-8h-1" />
                        </svg>
                        <span>ត្រឡប់ក្រោយ</span>
                    </a>
                </div>
                <hr class="text-slate-400 pb-4">
                <div class="w-full max-lg:overflow-x-auto">
                    <form action="{{ route('admin.meeting.update', $meeting->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-2 max-lg:grid-cols-1 gap-4 max-lg:gap-0">
                            {{-- Title --}}
                            <div class="mt-3">
                                <label for="title">ចំណងជើងនៃការប្រជុំ</label>
                                <input type="text" id="title" name="title" placeholder="សូមបំពេញចំណងជើង"
                                    value="{{ old('title', $meeting->title) }}"
                                    class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('title') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                @error('title')
                                    <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                @enderror
                            </div>


                            {{-- Body --}}
                            <div class="mt-3">
                                <label for="body">ព័ត៌មានលម្អិតនៃការប្រជុំ</label>
                                <input type="text" id="body" name="body"
                                    placeholder="សូមបំពេញព័ត៌មានលម្អិតនៃការប្រជុំ" value="{{ old('body', $meeting->body) }}"
                                    class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('body') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                @error('body')
                                    <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                @enderror
                            </div>


                            {{-- Date --}}
                            <div class="grid grid-cols-2 gap-4">
                                {{-- Start Date --}}
                                <div class="mt-3">
                                    <label for="start_date">ការបរិច្ឆេទថ្ងៃខែចាប់ផ្ដើម</label>
                                    <input type="date" id="start_date" name="start_date" placeholder="សូមបំពេញ"
                                        value="{{ old('start_date', $meeting->start_date) }}"
                                        class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('start_date') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">

                                    @error('start_date')
                                        <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- End Start Date --}}

                                {{-- End Date --}}
                                <div class="mt-3">
                                    <label for="end_date">ការបរិច្ឆេទថ្ងៃខែបញ្ចប់</label>
                                    <input type="date" id="end_date" name="end_date" placeholder="សូមបំពេញ"
                                        value="{{ old('end_date', $meeting->end_date) }}"
                                        class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('end_date') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">

                                    @error('end_date')
                                        <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- End End_date --}}
                            </div>

                            {{-- Date --}}
                            <div class="grid grid-cols-2 gap-4">
                                {{-- Start Time --}}
                                <div class="mt-3">
                                    <label for="start_time">ម៉ោងចូល</label>
                                    <input type="time" id="start_time" name="start_time" placeholder="សូមបំពេញ"
                                        value="{{ old('start_time', $meeting->start_time) }}"
                                        class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('start_date') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                    @error('start_time')
                                        <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                    @enderror
                                </div>
                                {{-- End Start Time --}}

                                {{-- End Time --}}
                                <div class="mt-3">
                                    <label for="end_time">ម៉ោងចេញ</label>
                                    <input type="time" id="end_time" name="end_time" placeholder="សូមបំពេញ"
                                        value="{{ old('end_time', $meeting->end_time) }}"
                                        class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('end_date') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                    @error('end_time')
                                        <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                    @enderror
                                </div>

                                {{-- End Time --}}
                            </div>
                            {{--  --}}



                            {{--  --}}

                            <div class="mt-3">
                                <label for="location">ទីតាំងប្រជុំ</label>
                                <select name="location" id="location"
                                    class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('location') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">

                                    <option value="">-- សូមជ្រើសរើសទីតាំងប្រជុំ --</option>
                                    @foreach ($locals as $local)
                                        <option value="{{ $local->id }}"
                                            {{ $meeting->local_id == $local->id ? 'selected' : '' }}>
                                            {{ $local->title }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('location')
                                    <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="mt-3">
                                <label for="members">អង្គចូលរួមប្រជុំ</label>
                                <select name="members[]" id="members" multiple
                                    class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('members') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                    @foreach ($members as $member)
                                        <option value="{{ $member->id }}"
                                            {{ in_array($member->id, $meeting->members->pluck('id')->toArray()) ? 'selected' : '' }}>
                                            {{ $member->title }}
                                        </option>
                                    @endforeach
                                </select>


                                @error('members')
                                    <span class="text-red-400 text-xs font-poppins">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>
                        <hr class="text-slate-400 my-4">
                        <div class="w-full flex justify-end items-center mb-4">
                            <button type="submit"
                                class="px-4 py-2 cursor-pointer bg-blue-600 hover:bg-blue-500 active:bg-blue-600 text-white rounded-md">រក្សាទុក</button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
