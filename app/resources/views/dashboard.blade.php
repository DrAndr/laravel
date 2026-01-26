<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- navigation tabs --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="py-4 text-gray-900">
                    {{-- tabs section --}}
                    <ul class="flex flex-wrap text-sm font-medium text-center text-body justify-center ">
                        <li class="me-2 flex">
                            <a href="#" class="inline-block px-4 py-2 text-white bg-blue-500 rounded-lg active"
                                aria-current="page">All</a>
                        </li>
                        @foreach ($categories as $category)
                            <li class="me-2 flex">
                                <a href="#"
                                    class="inline-block px-4 py-2 rounded-lg hover:text-gray-700 hover:bg-gray-100">
                                    {{ $category->name }}</a>
                            </li>
                        @endforeach
                    </ul>
                    {{-- end tabs section --}}
                </div>
            </div>

            {{-- end navigation tabs --}}
            {{-- content area --}}
            <div class="mt-8 text-gray-900 flex flex-wrap gap-6 justify-center">
                @foreach ($posts as $post)
                    <div
                        class="bg-neutral-primary-soft block 
                        max-w-sm border border-default 
                        overflow-hidden rounded-lg shadow-xs
                        flex flex-col justify-between
                        ">
                        <a href="#">
                            <img class="rounded-t-base" src="https://flowbite.com/docs/images/blog/image-1.jpg"
                                alt="" />
                        </a>
                        <div class="p-6 flex justify-space-between flex-col">
                            <a href="#">
                                <h5 class="mt-3 mb-6 text-2xl font-semibold tracking-tight text-heading">
                                    {{ $post->title }}
                                </h5>
                            </a>
                            <div class="mb-3 text-gray-700 font-normal grow-1">
                                {{ Str::words($post->content, 15) }}
                            </div>
                            <a href="#"
                                class="inline-flex items-center 
                                text-white 
                                bg-blue-500 
                                box-border border 
                                border-transparent 
                                hover:bg-blue-700 
                                focus:ring-4 
                                focus:ring-brand-medium 
                                shadow-xs font-medium 
                                leading-5 
                                rounded-lg text-sm px-4 py-2.5 
                                focus:outline-none
                                ">
                                Read more
                                <svg class="w-4 h-4 ms-1.5 rtl:rotate-180 -me-0.5" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M19 12H5m14 0-4 4m4-4-4-4" />
                                </svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            {{-- content area --}}
            {{ $posts->onEachSide(1)->links() }}
        </div>
    </div>
</x-app-layout>
