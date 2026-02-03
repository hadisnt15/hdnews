<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:titleHeader>{{ $titleHeader }}</x-slot:titleHeader>
    {{-- <h3>Welcome to My News Page!</h3> --}}


    <div class="relative overflow-x-auto">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        #
                    </th>
                    <th scope="col" class="px-6 py-3">
                        News Title
                    </th>
                    <th scope="col" class="px-6 py-3">
                        News Category
                    </th>
                    <th scope="col" class="px-6 py-3">
                        News Date
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Action
                    </th>
                </tr>
            </thead>
            @foreach ($news as $n)
                <tbody>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                        <th scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $loop->iteration }}
                        </th>
                        <th scope="row"
                            class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $n->news_title }}
                        </th>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{ $n->category->category_name }}
                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            {{-- {{ $n->news_date }} --}}
                            {{-- {{ $n->news_date->format('d M Y') }} --}}
                            {{ \Carbon\Carbon::parse($n->news_date)->format('d-M-Y') }}

                        </td>
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                            <button data-modal-target="large-modal-view" data-modal-toggle="large-modal-view"
                                type="button" data-title="{{ $n->news_title }}" data-content="{{ $n->news_content }}"
                                data-category="{{ $n->category->category_name }}" data-author="{{ $n->author->name }}"
                                data-date="{{ \Carbon\Carbon::parse($n->news_date)->format('d-M-Y') }}"
                                class="bg-blue-500 rounded open-modal-view-btn"><i class="ri-eye-fill"></i></button>
                            <button @click="open-modal-update-btn{{ $n->news_slug }} = true"
                                data-modal-target="large-modal-update" data-modal-toggle="large-modal-update"
                                type="button" data-title="{{ $n->news_title }}" data-content="{{ $n->news_content }}"
                                data-category="{{ $n->category->category_name }}" data-author="{{ $n->author->name }}"
                                data-date="{{ \Carbon\Carbon::parse($n->news_date)->format('d-M-Y') }}"
                                class="bg-green-500 rounded open-modal-update-btn"><i
                                    class="ri-edit-2-fill"></i></button>
                            <button type="button" class="bg-red-500 rounded"><i
                                    class="ri-delete-bin-2-fill"></i></button>
                            {{-- <button class="open-modal-view-btn bg-blue-500 rounded"
                                data-title="{{ $n->news_title }}" data-content="{{ $n->news_content }}">
                                <i class="ri-eye-fill"></i> --}}
                            </button>
                        </td>
                    </tr>
                </tbody>
                <!-- Large Modal Update -->
                <div id="large-modal-update" tabindex="-1" x-data="{ open - modal - update - btn{{ $n->news_slug }}: false }"
                    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative w-full max-w-4xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                            <!-- Modal header -->
                            <div
                                class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                                {{-- <h3 class="text-xl font-medium text-gray-900 dark:text-white">Update New//s</h3> --}}
                                <button type="button"
                                    class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                                    data-modal-hide="large-modal-update">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <form class="max-w-lg mx-auto" method="post" action="route">
                                    @csrf
                                    <h2 class="text-xl font-semibold mb-4">Update User #{{ $n->news_title }}</h2>
                                    <div class="mb-5">
                                        <label for="news_title"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">News
                                            Title</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none me-8">
                                                <i class="ri-info-card-fill text-white"></i>
                                            </div>
                                            <input type="text" id="news_title"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="News Title" required value="{{ $n->news_title }}" />
                                        </div>
                                    </div>
                                    <div class="mb-5">
                                        <label for="news_category"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">News
                                            Date</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                <i class="ri-calendar-check-fill text-white"></i>
                                            </div>
                                            <input datepicker id="default-datepicker" type="text"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                                placeholder="News Date">
                                        </div>
                                    </div>
                                    <div class="mb-5">
                                        <label for="news_category"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">News
                                            Category</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3.5 pointer-events-none">
                                                <i class="ri-calendar-check-fill text-white"></i>
                                            </div>
                                            <select id="countries"
                                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full ps-10 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
                                                <option selected>News Category</option>
                                                <option value="US">United States</option>
                                                <option value="CA">Canada</option>
                                                <option value="FR">France</option>
                                                <option value="DE">Germany</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-5">
                                        <label for="news_image"
                                            class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">News
                                            Image</label>
                                        <label for="dropzone-file"
                                            class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500 dark:hover:bg-gray-600">
                                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400"
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 20 16">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                                </svg>
                                                <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                                        class="font-semibold">Click to upload</span> or drag and drop
                                                </p>
                                                <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG, JPG or
                                                    GIF (MAX.
                                                    800x400px)</p>
                                            </div>
                                            <input id="dropzone-file" type="file" class="hidden" />
                                        </label>
                                    </div>
                                    <button type="submit"
                                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm w-full sm:w-auto px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Update</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </table>
    </div>
    <!-- Large Modal View -->
    <div id="large-modal-view" tabindex="-1"
        class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative w-full max-w-4xl max-h-full">
            <!-- Modal content -->
            <div class="relative bg-white rounded-lg shadow-sm dark:bg-gray-700">
                <!-- Modal header -->
                <div
                    class="flex items-center justify-between p-4 md:p-5 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <h3 class="text-xl font-medium text-gray-900 dark:text-white" id="modalTitle"></h3>
                    <button type="button"
                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
                        data-modal-hide="large-modal-view">
                        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 14 14">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                        </svg>
                        <span class="sr-only">Close modal</span>
                    </button>
                </div>
                <div
                    class="flex items-center justify-between px-4 md:px-5 py-2 border-b rounded-t dark:border-gray-600 border-gray-200">
                    <p class="text-sm text-gray-900 dark:text-white">
                        About <span class="font-medium" id="modalCategory"></span> by <span class="font-medium"
                            id="modalAuthor"></span>
                    </p>
                    <p class="text-sm text-gray-900 dark:text-white">
                        <span class="font-medium" id="modalDate"></span>
                    </p>
                </div>
                <!-- Modal body -->
                <div class="p-4 md:p-5 space-y-4">
                    <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400" id="modalContent"></p>
                    {{-- <img src="img/hadi.jpg" alt=""> --}}
                    <figure
                        class="relative mx-auto max-w-sm transition-all duration-300 cursor-pointer filter grayscale hover:grayscale-0">
                        <a href="#">
                            <img class="rounded-lg" src="img/hadi.jpg" alt="image description">
                        </a>
                        <figcaption class="absolute px-4 text-lg text-white bottom-6">
                            <p>Do you want to get notified when a new component is added to Flowbite?</p>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </div>


    <script>
        // Fungsi buka modal
        function openModalView(title, content, category, author, date) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalContent').innerText = content;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalAuthor').innerText = author;
            document.getElementById('modalDate').innerText = date;
            document.getElementById('large-modal-view').classList.remove('hidden');
            document.getElementById('large-modal-view').classList.add('flex');
        }

        function openModalUpdate(title, content, category, author, date) {
            document.getElementById('modalTitle').innerText = title;
            document.getElementById('modalContent').innerText = content;
            document.getElementById('modalCategory').innerText = category;
            document.getElementById('modalAuthor').innerText = author;
            document.getElementById('modalDate').innerText = date;
            document.getElementById('large-modal-update').classList.remove('hidden');
            document.getElementById('large-modal-update').classList.add('flex');
        }

        // Tutup modal
        // function closeModal() {
        //     document.getElementById('large-modal-view').classList.remove('flex');
        //     document.getElementById('large-modal-view').classList.add('hidden');
        // }

        // Saat DOM sudah siap
        document.addEventListener('DOMContentLoaded', function() {
            const buttonsView = document.querySelectorAll('.open-modal-view-btn');
            buttonsView.forEach(button => {
                button.addEventListener('click', function() {
                    const title = this.getAttribute('data-title');
                    const content = this.getAttribute('data-content');
                    const category = this.getAttribute('data-category');
                    const author = this.getAttribute('data-author');
                    const date = this.getAttribute('data-date');
                    openModalView(title, content, category, author, date);
                });
            });

            const buttonsUpdate = document.querySelectorAll('.open-modal-update-btn');
            buttonsUpdate.forEach(button => {
                button.addEventListener('click', function() {
                    const title = this.getAttribute('data-title');
                    const content = this.getAttribute('data-content');
                    const category = this.getAttribute('data-category');
                    const author = this.getAttribute('data-author');
                    const date = this.getAttribute('data-date');
                    openModalUpdate(title, content, category, author, date);
                });
            });
        });
    </script>

</x-layout>
