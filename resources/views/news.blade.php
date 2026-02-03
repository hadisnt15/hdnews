<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:titleHeader>{{ $titleHeader }}</x-slot:titleHeader>

    {{ $news->links() }}
    <div class="my-4 py-8 px-4 mx-auto max-w-screen-xl lg:py-16 lg:px-6">
        <div class="grid gap-8 lg:grid-cols-3 md:grid-cols-2">
            @forelse ($news as $n)
                {{-- <div class="grid grid-cols-[1fr_4fr] border-b border-gray-300">
            <div>
                <img src="img/{{ $n['news_image'] }}" alt="" width="200" class="border border-zinc-600 rounded-md">
            </div>
            <div>
                <article class="py-8 max-w-screen-md ">
                    <a href="/news/{{ $n['news_slug'] }}" class="hover:underline">
                        <h2 class="mb-1 text-3xl tracking-tight font-bold text-gray-900">{{ $n['news_title'] }}</h2>
                    </a>
                    <div>
                        By <a href="/authors/{{ $n->author->username }}" class="hover:underline text-base  text-gray-500">{{ $n->author->name }}</a> 
                        in <a href="/categories/{{ $n->category->category_slug }}" class="hover:underline text-base  text-gray-500">{{ $n->category->category_name }}</a> | {{ $n['created_at']->diffForHumans() }}, {{ $n['news_date'] }}
                    </div>
                    <p class="my-4 font-light">
                        
                    </p>
                    <a href="/news/{{ $n['news_slug'] }}" class="font-medium text-blue-500 hover:underline">Read More!
                        &raquo;</a>
                </article>
            </div>
        </div> --}}

                <article
                    class="p-6 bg-white rounded-lg border border-gray-200 shadow-md dark:bg-gray-800 dark:border-gray-700">
                    <div class="flex justify-between items-center mb-5 text-gray-500">
                        <span
                            class="bg-{{ $n->category->category_color }}-300 text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                            <a href="/news?category={{ $n->category->category_slug }}">{{ $n->category->category_name }}</a>
                        </span>
                        <span class="text-sm">{{ $n->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="mb-2 text-2xl font-bold tracking-tight text-gray-900 dark:text-white">
                        <a href="/news/{{ $n['news_slug'] }}">{{ $n['news_title'] }}</a>
                    </h2>
                    <p class="mb-5 font-light text-gray-500 dark:text-gray-400">
                        {{ Str::limit($n['news_content'], 100) }}.</p>
                    <div class="flex justify-between items-center">
                        <div class="flex items-center space-x-2">
                            <a href="/authors/{{ $n->author->username }}">
                                <img class="w-7 h-7 rounded-full"
                                    src="https://flowbite.s3.amazonaws.com/blocks/marketing-ui/avatars/jese-leos.png"
                                    alt="{{ $n->author->name }}" />
                            </a>
                            <span class="font-medium dark:text-white text-xs">
                                <a href="/news?author={{ $n->author->username }}">{{ $n->author->name }}</a>
                            </span>
                        </div>
                        <a href="/news/{{ $n['news_slug'] }}"
                            class="inline-flex items-center font-medium text-blue-600 dark:text-primary-500 hover:underline text-xs">
                            Read more &raquo;
                        </a>
                    </div>
                </article>
            @empty
                <div>
                    <p class="font-semibold text-xl my-">News Not Found!</p>
                    <a href="/news" class="block text-blue-600 hover:underline">&laquo; Check Other News</a>
                </div>
            @endforelse
        </div>
    </div>
    {{ $news->links() }}


</x-layout>
