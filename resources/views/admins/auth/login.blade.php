@extends('layouts.admin')

@section('title', 'Login')

@section('contents')
    <main class="w-full min-h-screen bg-slate-100 flex max-lg:flex-col items-center p-6 justify-center gap-6">
        {{-- Block Image --}}

        <div class="w-1/3 max-lg:w-1/2">
            <img src="https://events.kidan.co/public/portals/20081281654/siteResources/7574000001232580?_=1717592040675"
                alt="">
        </div>
        {{-- Block Form --}}
        <div class="w-full max-w-md bg-white shadow-lg rounded-lg p-6">
            <h2 class="text-2xl font-semibold text-center text-blue-600 mb-6 font-poppins">Admin Login</h2>

            @if (session('error'))
                <div class="mb-4 text-sm text-red-600 bg-red-100 px-4 py-2 rounded font-noto-serif-khmer">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700">Email Address</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-400 focus:ring-blue-200 focus:outline-none"
                         autofocus>
                    @error('email')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" id="password"
                        class="mt-1 block w-full rounded-md border border-slate-300 px-3 py-2 focus:border-blue-400 focus:ring-blue-200 focus:outline-none"
                        >
                    @error('password')
                        <span class="text-xs text-red-500 mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600">
                        <span class="ml-2 text-sm text-slate-600">Remember me</span>
                    </label>
                    <a href="#" class="text-sm text-blue-500 hover:underline">Forgot password?</a>
                </div>

                <div>
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-500 cursor-pointer text-white py-2 rounded-md transition duration-200">
                        Login
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
