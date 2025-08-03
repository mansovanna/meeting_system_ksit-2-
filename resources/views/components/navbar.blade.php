<nav class=" w-full max-w-[calc(100%-15rem)] max-lg:max-w-[calc(100%)]  fixed top-0  right-0   bg-white shadow z-40">
    <div class="w-full flex justify-between items-center h-18 p-3">
        {{-- Block logo and menu icon button --}}

        <div class="flex justify-start items-center gap-3 ">
            {{-- Block logo --}}

            {{-- <div class="w-4 h-4 md:hidden bg-amber-300 peer-checked:bg-blue-500 transition-colors duration-300"></div> --}}
            {{-- end Block Logo --}}

            {{-- icon button menu --}}

            <label for="checkbox" class="cursor-pointer max-lg:block hidden">
                <input id="checkbox" type="checkbox" class="peer hidden">
                <div class="bg-slate-300 p-1 rounded-md hover:bg-sky-400 transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path fill="currentColor"
                            d="M4 18a.97.97 0 0 1-.712-.288A.97.97 0 0 1 3 17q0-.424.288-.712A.97.97 0 0 1 4 16h11q.425 0 .713.288A.97.97 0 0 1 16 17q0 .424-.287.712A.97.97 0 0 1 15 18z"
                            class="duoicon-primary-layer" />
                        <path fill="currentColor"
                            d="m17.4 12l2.9 2.9a.95.95 0 0 1 .275.7a.95.95 0 0 1-.275.7a.95.95 0 0 1-.7.275a.95.95 0 0 1-.7-.275l-3.6-3.6a.96.96 0 0 1-.3-.7q0-.4.3-.7l3.6-3.6a.95.95 0 0 1 .7-.275q.425 0 .7.275a.95.95 0 0 1 .275.7a.95.95 0 0 1-.275.7z"
                            class="duoicon-secondary-layer" opacity="0.3" />
                        <path fill="currentColor"
                            d="M4 8a.97.97 0 0 1-.712-.287A.97.97 0 0 1 3 7q0-.425.288-.713A.97.97 0 0 1 4 6h11a.97.97 0 0 1 .713.287A.97.97 0 0 1 16 7a.97.97 0 0 1-.287.713A.97.97 0 0 1 15 8z"
                            class="duoicon-primary-layer" />
                        <path fill="currentColor"
                            d="M4 13a.97.97 0 0 1-.712-.288A.97.97 0 0 1 3 12q0-.425.288-.713A.97.97 0 0 1 4 11h8a.97.97 0 0 1 .713.287A.97.97 0 0 1 13 12q0 .424-.287.712A.97.97 0 0 1 12 13z"
                            class="duoicon-secondary-layer" opacity="0.3" />
                    </svg>
                </div>
            </label>
            {{-- end icon button menu --}}


        </div>

        {{-- end Block logo and menu icon button --}}

        <ul class="w-full max-w-52 flex justify-end items-center ">
            <li>
                <div>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="p-2 bg-red-500 rounded-full text-white hover:bg-red-400 active:bg-red-500 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                                <path fill="none" stroke="currentColor" stroke-linecap="round"
                                    stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 17.625c-.074 1.852-1.617 3.424-3.684 3.374c-.481-.012-1.076-.18-2.265-.515c-2.861-.807-5.345-2.164-5.941-5.203C3 14.724 3 14.095 3 12.837v-1.674c0-1.257 0-1.886.11-2.445c.596-3.038 3.08-4.395 5.941-5.202c1.19-.335 1.784-.503 2.265-.515c2.067-.05 3.61 1.522 3.684 3.374M21 12H10m11 0c0-.7-1.994-2.008-2.5-2.5M21 12c0 .7-1.994 2.008-2.5 2.5" />
                            </svg>
                        </button>
                    </form>
                </div>
            </li>
            <li class="w-full  relative flex justify-end">
                <a href="javascript:;">
                    <div class="flex flex-row items-center gap-2 group ">
                        <div class="flex flex-col justify-center items-start">
                            <p class="font-bold text-slate-500 group-hover:text-blue-600">Jonh Ana</p>
                            <p class="text-xs font-medium text-slate-400 group-hover:text-blue-500">Develoment</p>
                        </div>

                        <img class="size-12 rounded-full object-cover outline-3 outline-transparent group-hover:outline-sky-300 transition-all fade-in 0.5s ease-in-out forwards group-active:outline-blue-400"
                            src="https://images.pexels.com/photos/1704488/pexels-photo-1704488.jpeg?cs=srgb&dl=pexels-sulimansallehi-1704488.jpg&fm=jpg"
                            alt="">
                    </div>
                </a>

                {{-- popup profile --}}
                <ul
                    class="hidden bg-white absolute p-3 w-full max-w-[40rem] shadow-md top-16 border border-slate-200 rounded-md  flex-col gap-1">
                    <li class="group">
                        <a href="#">
                            <div
                                class="flex flex-row justify-start gap-1.5 items-center font-medium text-slate-400 group-hover:text-blue-600">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor"
                                        d="M19.9 12.66a1 1 0 0 1 0-1.32l1.28-1.44a1 1 0 0 0 .12-1.17l-2-3.46a1 1 0 0 0-1.07-.48l-1.88.38a1 1 0 0 1-1.15-.66l-.61-1.83a1 1 0 0 0-.95-.68h-4a1 1 0 0 0-1 .68l-.56 1.83a1 1 0 0 1-1.15.66L5 4.79a1 1 0 0 0-1 .48L2 8.73a1 1 0 0 0 .1 1.17l1.27 1.44a1 1 0 0 1 0 1.32L2.1 14.1a1 1 0 0 0-.1 1.17l2 3.46a1 1 0 0 0 1.07.48l1.88-.38a1 1 0 0 1 1.15.66l.61 1.83a1 1 0 0 0 1 .68h4a1 1 0 0 0 .95-.68l.61-1.83a1 1 0 0 1 1.15-.66l1.88.38a1 1 0 0 0 1.07-.48l2-3.46a1 1 0 0 0-.12-1.17ZM18.41 14l.8.9l-1.28 2.22l-1.18-.24a3 3 0 0 0-3.45 2L12.92 20h-2.56L10 18.86a3 3 0 0 0-3.45-2l-1.18.24l-1.3-2.21l.8-.9a3 3 0 0 0 0-4l-.8-.9l1.28-2.2l1.18.24a3 3 0 0 0 3.45-2L10.36 4h2.56l.38 1.14a3 3 0 0 0 3.45 2l1.18-.24l1.28 2.22l-.8.9a3 3 0 0 0 0 3.98m-6.77-6a4 4 0 1 0 4 4a4 4 0 0 0-4-4m0 6a2 2 0 1 1 2-2a2 2 0 0 1-2 2" />
                                </svg>
                                <p>Settings</p>
                            </div>
                        </a>
                    </li>

                    <li>
                        <hr class="text-slate-300">
                    </li>
                    <li class="group">
                        <a href="#">
                            <div
                                class="flex flex-row justify-start gap-1.5 items-center font-medium text-red-300 group-hover:text-red-400">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd"
                                        d="M10.796 2.244C12.653 1.826 14 3.422 14 5v14c0 1.578-1.347 3.174-3.204 2.756C6.334 20.752 3 16.766 3 12s3.334-8.752 7.796-9.756m5.497 6.049a1 1 0 0 1 1.414 0l3 3a1 1 0 0 1 0 1.414l-3 3a1 1 0 0 1-1.414-1.414L17.586 13H9a1 1 0 1 1 0-2h8.586l-1.293-1.293a1 1 0 0 1 0-1.414"
                                        clip-rule="evenodd" />
                                </svg>
                                <p>Settings</p>
                            </div>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
