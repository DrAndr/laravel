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
                    <x-category-tabs>
                        No categories found.
                    </x-category-tabs>
                    {{-- end tabs section --}}
                </div>
            </div>

            {{-- end navigation tabs --}}
            {{-- content area --}}
            <div class="mt-8 text-gray-900 flex flex-wrap gap-6 justify-center">
                @forelse ($posts as $p)
                    <x-post-item :post="$p"></x-post-item>
                @empty
                    <div class="text-center text-grqy-400 py-16">No posts found.</div>
                @endforelse
            </div>
            {{-- content area --}}
            <div class="my-5 flex justify-center">
                {{ $posts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
