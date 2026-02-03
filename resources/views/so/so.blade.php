<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>
    <x-slot:titleHeader>{{ $titleHeader }}</x-slot:titleHeader>
    @if (session('Success'))
        <div class="alert alert-success">{{ session('Success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="max-w-4xl mx-auto bg-gray-300 px-2 py-2 rounded" action="{{ route('order.store') }}" method="post">
        @csrf
        <div class="grid md:grid-cols-2 md:gap-6">
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="OrdrRefNum" id="OrdrRefNum"
                    class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                    placeholder=" " required />
                <label for="OrdrRefNum"
                    class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Nomor
                    SO</label>
            </div>
            <div class="relative z-0 w-full mb-5 group">
                <input type="date" name="OrdrDocDate" id="OrdrDocDate"
                    class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                    placeholder=" " required />
                <label for="OrdrDocDate"
                    class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Tanggal
                    SO</label>
            </div>
        </div>
        <div class="grid md:grid-cols-2 md:gap-6">
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="OrdrCrdCode" id="OrdrCrdCode"
                    class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                    placeholder=" " required />
                <label for="OrdrCrdCode"
                    class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Kode
                    Customer</label>
            </div>
            <div class="relative z-0 w-full mb-5 group">
                <input type="text" name="OrdrSlpCode" id="OrdrSlpCode"
                    class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                    placeholder=" " required />
                <label for="OrdrSlpCode"
                    class="peer-focus:font-medium absolute text-sm text-gray-500 dark:text-gray-400 duration-300 transform -translate-y-6 scale-75 top-3 -z-10 origin-[0] peer-focus:start-0 rtl:peer-focus:translate-x-1/4 peer-focus:text-blue-600 peer-focus:dark:text-blue-500 peer-placeholder-shown:scale-100 peer-placeholder-shown:translate-y-0 peer-focus:scale-75 peer-focus:-translate-y-6">Kode
                    Sales</label>
            </div>
        </div>


        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table id="items-table" class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            Kode Item
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Kode Item
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Qty
                        </th>
                        <th scope="col" class="px-6 py-3">
                            <button type="button"
                                class="font-medium text-blue-600 dark:text-blue-500 hover:bg-blue-500 hover:text-white rounded px-2"
                                onclick="addItem()"><span class="font-bold">TAMBAH ITEM</span></button>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                        <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white">
                            <input type="text" name="items[0][ItmCode]"
                                class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                placeholder=" " required />
                        </td>
                        {{-- <td class="px-6 py-4 font-semibold text-gray-900 dark:text-black">
                            <select name="items[0][ItmCode]" id="item-select" class="select2">
                                <option value="">-- Pilih Item --</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->ItmCode }}">{{ $item->ItmCode }} -
                                        {{ $item->ItmName }}</option>
                                @endforeach
                            </select>
                        </td> --}}
                        <td>
                            <select name="items[0][ItmCode]" id="item-select" class="select2">
                                <option value="">-- Pilih Item --</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->ItmCode }}">{{ $item->ItmCode }} -
                                        {{ $item->ItmName }}</option>
                                @endforeach
                            </select>
                        </td>
                        <td class="px-6 py-2">
                            <div class="flex items-center">
                                <div>
                                    <input type="number" name="items[0][Ordr1ItmQty]"
                                        class="block py-2.5 px-0 max-w-3xs text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                                        placeholder=" " required min="1" />
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <button type="button"
                                class="font-medium text-red-600 dark:text-red-500 hover:bg-red-500 hover:text-white rounded px-2"
                                onclick="removeItem(this)"><span class="font-bold">HAPUS ITEM</span></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <button type="submit"
            class="w-full text-gray-700 uppercase dark:text-gray-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:hover:bg-primary-700 dark:focus:ring-primary-800"><span
                class="font-bold">INPUT SO</span></button>

    </form>


    <script>
        let itemIndex = 1;
        $('.select2').select2();

        function addItem() {
            const tableBody = document.querySelector('#items-table tbody');
            const newRow = document.createElement('tr');

            newRow.innerHTML = `
            <td class="px-6 py-4 font-semibold text-gray-900 dark:text-white dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                <input type="text" name="items[${itemIndex}][ItmCode]"
                    class="block py-2.5 px-0 w-full text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                    placeholder=" " required />
            </td>
            <td class="dark:bg-gray-800 ">
                <select name="items[0][ItmCode]" id="item-select" class="select2">
                    <option value="">-- Pilih Item --</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->ItmCode }}">{{ $item->ItmCode }} -
                            {{ $item->ItmName }}</option>
                    @endforeach
                </select>
            </td>
            <td class="px-6 py-2 dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                <div class="flex items-center">
                    <div>
                        <input type="number" name="items[${itemIndex}][Ordr1ItmQty]"
                            class="block py-2.5 px-0 max-w-3xs text-sm text-gray-900 bg-transparent border-0 border-b-2 border-gray-300 appearance-none dark:text-white dark:border-gray-600 dark:focus:border-blue-500 focus:outline-none focus:ring-0 focus:border-blue-600 peer"
                            placeholder=" " required min="1" />
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                <button type="button" class="font-medium text-red-600 dark:text-red-500 hover:bg-red-500 hover:text-white rounded px-2" onclick="removeItem(this)">HAPUS ITEM</button>
            </td>
        `;

            tableBody.appendChild(newRow);
            $('.select2').select2();
            itemIndex++;
        }

        function removeItem(button) {
            button.closest('tr').remove();
        }
        $(document).ready(function() {
            $('#item-select').select2({
                placeholder: "Cari item...",
                allowClear: true
            });
        });
    </script>
    {{-- DROPDOWN ITEM --}}
    <script></script>
    {{-- END DROPDOWN ITEM --}}


</x-layout>
