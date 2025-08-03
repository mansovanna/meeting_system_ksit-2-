<aside
    class="left-0 max-lg:left-[100%] transition-all duration-300 ease-in-out w-full max-w-[15em] max-lg:max-w-full h-screen bg-slate-800 text-white fixed top-0 z-50">
    <div class="w-full">
        {{-- Bock  --}}
        <div class="w-full h-18 border-b-1 flex justify-center items-center p-3">
            <h1 class=" text-2xl font-bold">Admin Panel</h1>
        </div>
        @php
            $route = request()->route()->getName();
        @endphp

        <ul class="w-full p-3 flex flex-col items-start gap-1 ">
            <li class="w-full">
                <a href="{{ route('admin.list') }}" class="w-full">
                    <div
                        class="w-full flex justify-start items-center gap-2 p-2  rounded-sm {{ $route == 'admin.list' ? 'bg-slate-600' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5">
                                <rect width="15" height="18.5" x="4.5" y="2.75" rx="3.5" />
                                <path d="M8.5 6.755h7m-7 4h7m-7 4H12" />
                            </g>
                        </svg>
                        <p>Meetings</p>
                    </div>
                </a>
            </li>


            <li class="w-full">
                <a href="{{ route('admin.local_meetings.list') }}" class="w-full">
                    <div
                        class="w-full flex justify-start items-center gap-2 p-2  rounded-sm {{ $route == 'admin.local_meetings.list' ? 'bg-slate-600' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 20 20">
                            <g fill="currentColor">
                                <path fill-rule="evenodd"
                                    d="M10 8.5a2 2 0 1 0 0-4a2 2 0 0 0 0 4m0-3a1 1 0 1 1 0 2a1 1 0 0 1 0-2"
                                    clip-rule="evenodd" />
                                <path fill-rule="evenodd"
                                    d="M5.5 6.286C5.5 8.959 8.153 13.5 10 13.5c1.848 0 4.5-4.541 4.5-7.214C14.5 3.65 12.493 1.5 10 1.5S5.5 3.65 5.5 6.286m8 0c0 2.193-2.348 6.214-3.5 6.214c-1.151 0-3.5-4.02-3.5-6.214C6.5 4.187 8.075 2.5 10 2.5s3.5 1.687 3.5 3.786"
                                    clip-rule="evenodd" />
                                <path
                                    d="M13.435 9.14a.5.5 0 0 1 .369-.929a3 3 0 0 1 1.74 1.84l1.334 4A3 3 0 0 1 14.03 18H5.97a3 3 0 0 1-2.846-3.949l1.333-4A3 3 0 0 1 6.24 8.194a.5.5 0 1 1 .355.935a2 2 0 0 0-1.19 1.239l-1.333 4A2 2 0 0 0 5.97 17h8.062a2 2 0 0 0 1.897-2.633l-1.332-4a2 2 0 0 0-1.16-1.226" />
                            </g>
                        </svg>
                        <p>Local Meetings</p>
                    </div>
                </a>
            </li>


            <li class="w-full">
                <a href="{{ route('admin.member.list') }}" class="w-full">
                    <div
                        class="w-full flex justify-start items-center gap-2 p-2  rounded-sm {{ $route == 'admin.member.list' ? 'bg-slate-600' : '' }}">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M1 17.2q0-.85.438-1.562T2.6 14.55q1.55-.775 3.15-1.162T9 13t3.25.388t3.15 1.162q.725.375 1.163 1.088T17 17.2v.8q0 .825-.587 1.413T15 20H3q-.825 0-1.412-.587T1 18zM21 20h-2.55q.275-.45.413-.962T19 18v-1q0-1.1-.612-2.113T16.65 13.15q1.275.15 2.4.513t2.1.887q.9.5 1.375 1.112T23 17v1q0 .825-.587 1.413T21 20M9 12q-1.65 0-2.825-1.175T5 8t1.175-2.825T9 4t2.825 1.175T13 8t-1.175 2.825T9 12m10-4q0 1.65-1.175 2.825T15 12q-.275 0-.7-.062t-.7-.138q.675-.8 1.038-1.775T15 8t-.362-2.025T13.6 4.2q.35-.125.7-.163T15 4q1.65 0 2.825 1.175T19 8M3 18h12v-.8q0-.275-.137-.5t-.363-.35q-1.35-.675-2.725-1.012T9 15t-2.775.338T3.5 16.35q-.225.125-.363.35T3 17.2zm6-8q.825 0 1.413-.587T11 8t-.587-1.412T9 6t-1.412.588T7 8t.588 1.413T9 10m0-2" />
                        </svg>
                        <p>Members</p>
                    </div>
                </a>
            </li>

            <li class="w-full">
                <a href="{{ route('index.info') }}" class="w-full">
                    <div class="flex justify-start items-center gap-2 p-2  rounded-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5">
                                <path
                                    d="M21.544 11.045c.304.426.456.64.456.955c0 .316-.152.529-.456.955C20.178 14.871 16.689 19 12 19c-4.69 0-8.178-4.13-9.544-6.045C2.152 12.529 2 12.315 2 12c0-.316.152-.529.456-.955C3.822 9.129 7.311 5 12 5c4.69 0 8.178 4.13 9.544 6.045" />
                                <path d="M15 12a3 3 0 1 0-6 0a3 3 0 0 0 6 0" />
                            </g>
                        </svg>
                        <p>Views side</p>
                    </div>
                </a>
            </li>
        </ul>
    </div>
</aside>
