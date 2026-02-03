<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:titleHeader>{{ $titleHeader }}</x-slot:titleHeader>

    {{-- <article class="py-8 max-w-screen-md border-b border-gray-300">
        <h2 class="mb-1 text-3xl tracking-tight font-bold text-gray-900">{{ $n['news_title'] }}</h2>
        <div class="text-base text-gray-500">
            By <a href="/authors/{{ $n->author->username }}" class="hover:underline text-base  text-gray-500">{{ $n->author->name }}</a> 
            in <a href="/categories/{{ $n->category->category_slug }}" class="hover:underline text-base  text-gray-500">{{ $n->category->category_name }}</a> | {{ $n['created_at']->diffForHumans() }}, {{ $n['news_date'] }}
        </div>
        <p class="my-4 font-light">
            {{ $n['news_content'] }}
        </p>
        <a href="/news" class="font-medium text-blue-500 hover:underline">&laquo; Check Other News!</a>
    </article> --}}
    <!--
Install the "flowbite-typography" NPM package to apply styles and format the article content:

URL: https://flowbite.com/docs/components/typography/
-->

    <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
        <div class="flex justify-between px-4 mx-auto max-w-screen-xl ">
            <article
                class="mx-auto w-full max-w-4xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                <header class="mb-4 lg:mb-6 not-format">
                    <a href="/news" class="font-medium text-xs text-blue-600 hover:underline">&laquo; Back to News
                        Page</a>
                    <address class="flex items-center my-6 not-italic">
                        <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                            <a href="/news?author={{ $n->author->username }}"><img class="mr-4 w-16 h-16 rounded-full"
                                    src="https://flowbite.com/docs/images/people/profile-picture-2.jpg"
                                    alt="{{ $n->author->name }}"></a>
                            <div>
                                <a href="/news?author={{ $n->author->username }}" rel="author"
                                    class="text-xl font-bold text-gray-900 dark:text-white">{{ $n->author->name }}</a>
                                {{-- <p class="text-base text-gray-500 dark:text-gray-400">Graphic Designer, educator & CEO
                                    Flowbite</p> --}}
                                <p class="text-base text-gray-500 dark:text-gray-400">
                                    {{ $n['created_at']->diffForHumans() }}
                                    {{-- {{ $n['news_date'] }}, --}}
                                    {{ '(' . $n['created_at']->format('F d, Y  H:i') . ')' }}
                                </p>
                                <span
                                    class="bg-{{ $n->category->category_color }}-300 text-primary-800 text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                    <a
                                        href="/news?categories={{ $n->category->category_slug }}">{{ $n->category->category_name }}</a>
                                </span>
                            </div>
                        </div>
                    </address>
                    <h1
                        class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
                        {{ $n['news_title'] }}</h1>
                </header>
                <p>{{ $n['news_content'] }}</p>
            </article>
        </div>
    </main>
</x-layout>
