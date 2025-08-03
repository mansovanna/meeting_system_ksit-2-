@extends('layouts.admin')

@section('title', 'Admin || Local Update')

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
        <main class="max-lg:ml-0 max-lg:mt-18 mt-18 ml-[15rem] w-full p-3 ">
            @if (session('error'))
                <div class="text-red-500 bg-red-100 px-4 py-2 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div class="w-full  bg-white p-4 rounded shadow font-noto-serif-khmer">
                <div class="w-full pb-4 flex justify-between items-center ">
                    <h2 class="text-xl font-semibold text-blue-500 max-lg:text-base text-left">ធ្វើបច្ចុប្បន្នភាព</h2>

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
                    <form action="{{ route('admin.local_meetings.update', $local->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="grid grid-cols-1 max-lg:grid-cols-1 gap-4 max-lg:gap-0">
                            {{-- Title --}}
                            <div class="mt-3">
                                <label for="title">ទីតាំងនៃការប្រជុំ</label>
                                <input type="text" name="title" id="title" value="{{ $local->title }}"
                                    placeholder="សូមបំពេញទីតាំងនៃការប្រជុំ"
                                    class="mt-2 p-3 w-full rounded-md border border-blue-400 focus:outline-1 focus:outline-blue-400 focus:ring-4 focus:ring-blue-200 {{ $errors->has('title') ? 'border-red-400 ring-red-300 focus:border-blue-400' : '' }}">
                                @error('title')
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
