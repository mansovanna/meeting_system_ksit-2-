<div class="fixed top-0 left-0 z-50 w-full h-screen  bg-slate-800/65  justify-center items-center hidden ">
    <div class="max-lg:w-[90%]  w-1/3 max-w-full   bg-white shadow-2xl rounded">
        <div class="flex justify-between items-center p-3">
            <h1 class="font-bold">Add Meetings</h1>

            <button
                class="p-1 rounded-full text-white items-center flex justify-center bg-red-500 hover:bg-red-400 active:bg-red-500 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 512 512">
                    <path fill="currentColor"
                        d="m289.94 256l95-95A24 24 0 0 0 351 127l-95 95l-95-95a24 24 0 0 0-34 34l95 95l-95 95a24 24 0 1 0 34 34l95-95l95 95a24 24 0 0 0 34-34Z" />
                </svg>
            </button>
        </div>
        <hr class="text-slate-300">

        @php
            $error = [
                'title' => null,
                'body' => 'Body is required data from clients',
                'start_date' => null,
                'end_date' => null,
                'start_time' => null,
                'end_time' => null,
                'members' => null,
                'location' => 'Location is reqiured!',
            ];
        @endphp

        <div class="w-full overflow-y-auto max-h-[80vh] ">
            {{--  --}}
            <div class="w-full px-3 ">
                <div>
                    <label for="title" class="font-medium">Title</label>

                    <input type="text" id="title"
                        class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['title'] ? 'border-red-400' : 'border-slate-400' }}"
                        placeholder="Enter body">

                    <span class="text-xs text-red-400 mt-1 {{ $error['title'] ? 'block' : 'hidden' }}">
                        {{ $error['title'] ?? 'N/A' }}
                    </span>
                </div>
            </div>


            <div class="w-full px-3 mt-3">
                <div>
                    <label for="body" class="font-medium">Body</label>

                    <input type="text" id="body"
                        class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['body'] ? 'border-red-400' : 'border-slate-400' }}"
                        placeholder="Enter body">

                    <span class="text-xs text-red-400 mt-1 {{ $error['body'] ? 'block' : 'hidden' }}">
                        {{ $error['body'] ?? 'N/A' }}
                    </span>
                </div>
            </div>



            <div class=" grid grid-cols-2 max-lg:grid-cols-1">
                <div class="w-full px-3 mt-3">
                    <div>
                        <label for="start_date" class="font-medium">Start Date</label>

                        <input type="date" id="start_date"
                            class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['start_date'] ? 'border-red-400' : 'border-slate-400' }}"
                            placeholder="Enter body">

                        <span class="text-xs text-red-400 mt-1 {{ $error['start_date'] ? 'block' : 'hidden' }}">
                            {{ $error['start_date'] ?? 'N/A' }}
                        </span>
                    </div>
                </div>

                <div class="w-full px-3 mt-3">
                    <div>
                        <label for="end_date" class="font-medium">End Date</label>

                        <input type="date" id="end_date"
                            class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['end_date'] ? 'border-red-400' : 'border-slate-400' }}"
                            placeholder="Enter body">

                        <span class="text-xs text-red-400 mt-1 {{ $error['end_date'] ? 'block' : 'hidden' }}">
                            {{ $error['end_date'] ?? 'N/A' }}
                        </span>
                    </div>
                </div>

            </div>

            {{--  --}}

            <div class=" grid grid-cols-2 max-lg:grid-cols-1">
                <div class="w-full px-3 mt-3">
                    <div>
                        <label for="start_time" class="font-medium">Start Time</label>

                        <input type="time" id="start_time"
                            class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['start_time'] ? 'border-red-400' : 'border-slate-400' }}"
                            placeholder="Enter Time">

                        <span class="text-xs text-red-400 mt-1 {{ $error['start_time'] ? 'block' : 'hidden' }}">
                            {{ $error['start_time'] ?? 'N/A' }}
                        </span>
                    </div>
                </div>

                <form class="w-full px-3 mt-3">
                    <div>
                        <label for="end_date" class="font-medium">End Time</label>

                        <input type="time" id="end_date"
                            class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['end_time'] ? 'border-red-400' : 'border-slate-400' }}"
                            placeholder="Enter Time">

                        <span class="text-xs text-red-400 mt-1 {{ $error['end_time'] ? 'block' : 'hidden' }}">
                            {{ $error['end_time'] ?? 'N/A' }}
                        </span>
                    </div>
                </form>

            </div>


            {{-- location --}}
            <div class="w-full px-3 mt-3">
                <div>
                    <label for="location" class="font-medium">Location</label>

                    <input type="text" id="location"
                        class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['location'] ? 'border-red-400' : 'border-slate-400' }}"
                        placeholder="Enter Location">

                    <span class="text-xs text-red-400 mt-1 {{ $error['location'] ? 'block' : 'hidden' }}">
                        {{ $error['location'] ?? 'N/A' }}
                    </span>
                </div>
            </div>




            {{-- Member --}}
            <div class="w-full px-3 mt-3">
                <div>
                    <label for="members" class="font-medium">Members</label>

                    <textarea name="" id="members" cols="30" rows="2"
                        class="w-full p-3 rounded-md border placeholder:text-slate-300 placeholder:font-normal text-blue-500 font-medium
                   focus:border-blue-300 focus:outline-3 focus:outline-blue-200 focus:right-2 focus:ring-blue-200
                   {{ $error['members'] ? 'border-red-400' : 'border-slate-400' }}"
                        placeholder="Enter Location"></textarea>
                    <span class="text-xs text-red-400 mt-1 {{ $error['members'] ? 'block' : 'hidden' }}">
                        {{ $error['members'] ?? 'N/A' }}
                    </span>
                </div>
            </div>


            <div class=" w-full flex justify-end items-center gap-4 mt-3 px-3">
                <button type="button"
                    class="px-4 p-2 bg-blue-600 rounded text-white cursor-pointer hover:bg-blue-500 active:bg-blue-600">Save</button>
            </div>

        </div>


        <span class="p-1"></span>
    </div>
</div>
