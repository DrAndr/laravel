<ul class="flex flex-wrap text-sm font-medium text-center text-body justify-center ">
    <li class="me-2 flex">
        <a href="#" class="inline-block px-4 py-2 text-white bg-blue-500 rounded-lg active"
            aria-current="page">All</a>
    </li>
    @forelse ($categories as $category)
        <li class="me-2 flex">
            <a href="#" class="inline-block px-4 py-2 rounded-lg hover:text-gray-700 hover:bg-gray-100">
                {{ $category->name }}</a>
        </li>
    @empty
        <div class="text-center text-grqy-400 py-16">
            {{ $slot }}
        </div>
    @endforelse
</ul>
