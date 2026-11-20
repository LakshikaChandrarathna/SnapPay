@extends('layout.master')

@section('page_heading', 'Products')

@section('content')
<div class="space-y-6 bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
    <!-- Top Header Buttons Section -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Products</h3>
            <p class="text-xs text-gray-500 mt-0.5">Manage your store products.</p>
        </div>
        <div class="flex items-center gap-2 self-end sm:self-center">
            <button class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-full text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-plus"></i> Add
            </button>
            <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-full text-sm font-medium transition-colors flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-download"></i> Download Excel
            </button>
        </div>
    </div>

    <!-- Datatable Controls (Show entries & Export Buttons) -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pt-4 border-t border-gray-100">
        <div class="flex items-center gap-2 text-sm text-gray-600">
            <span>Show</span>
            <select class="border border-gray-300 rounded px-2 py-1 bg-white focus:outline-none focus:border-blue-500">
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span>entries</span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            <button class="px-3 py-1.5 text-xs font-medium border border-gray-400 bg-white hover:bg-gray-50 rounded text-gray-700 flex items-center gap-1">
                <i class="fa-solid fa-file-csv text-gray-500"></i> Export CSV
            </button>
            <button class="px-3 py-1.5 text-xs font-medium border border-gray-400 bg-white hover:bg-gray-50 rounded text-gray-700 flex items-center gap-1">
                <i class="fa-solid fa-file-excel text-gray-500"></i> Export Excel
            </button>
            <button class="px-3 py-1.5 text-xs font-medium border border-gray-400 bg-white hover:bg-gray-50 rounded text-gray-700 flex items-center gap-1">
                <i class="fa-solid fa-print text-gray-500"></i> Print
            </button>
            <button class="px-3 py-1.5 text-xs font-medium border border-gray-400 bg-white hover:bg-gray-50 rounded text-gray-700 flex items-center gap-1">
                <i class="fa-solid fa-table-columns text-gray-500"></i> Column visibility
            </button>
            <button class="px-3 py-1.5 text-xs font-medium border border-gray-400 bg-white hover:bg-gray-50 rounded text-gray-700 flex items-center gap-1">
                <i class="fa-solid fa-file-pdf text-gray-500"></i> Export PDF <i class="fa-solid fa-caret-down text-[10px]"></i>
            </button>
        </div>

        <div class="w-full md:w-64">
            <input type="search" placeholder="Search..." class="w-full border border-gray-300 rounded px-3 py-1.5 text-sm focus:outline-none focus:border-blue-500">
        </div>
    </div>

    <!-- Table Section -->
    <div class="overflow-x-auto border border-gray-200 rounded-lg">
        <table class="min-w-full divide-y divide-gray-200 text-left text-xs">
            <thead class="bg-gray-50 text-gray-700 font-bold uppercase tracking-wider border-b border-gray-200">
                <tr>
                    <th class="p-3 w-10 text-center"><input type="checkbox" class="rounded border-gray-300"></th>
                    <th class="p-3">Product image</th>
                    <th class="p-3">Action</th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Product <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Business Location <i class="fa-solid fa-circle-info text-cyan-500"></i> <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Unit Purchase Price <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Selling Price <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Current stock <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Product Type <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Category <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Brand <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">Tax <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                    <th class="p-3 cursor-pointer hover:bg-gray-100">SKU <i class="fa-solid fa-sort text-gray-400 ml-1"></i></th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100 text-gray-700">
                <!-- Row 1 -->
                <tr class="hover:bg-gray-50/70">
                    <td class="p-3 text-center"><input type="checkbox" class="rounded border-gray-300"></td>
                    <td class="p-3">
                        <div class="w-12 h-12 bg-gray-100 rounded border border-gray-200 flex items-center justify-center">
                            <i class="fa-regular fa-image text-gray-400 text-lg"></i>
                        </div>
                    </td>
                    <td class="p-3">
                        <button class="px-3 py-1 bg-cyan-400 hover:bg-cyan-500 text-white rounded text-xs font-medium flex items-center gap-1 shadow-sm">
                            Actions <i class="fa-solid fa-caret-down text-[10px]"></i>
                        </button>
                    </td>
                    <td class="p-3 font-medium text-gray-900">
                        HP 15-AY020TU
                        <div class="mt-1 text-gray-500"><i class="fa-brands fa-wordpress"></i></div>
                    </td>
                    <td class="p-3">Ultimate Electronics</td>
                    <td class="p-3 font-semibold">$ 500.00</td>
                    <td class="p-3 font-semibold">$ 625.00</td>
                    <td class="p-3">14.00 Units</td>
                    <td class="p-3">Single</td>
                    <td class="p-3">Laptops</td>
                    <td class="p-3">HP</td>
                    <td class="p-3">-</td>
                    <td class="p-3">AE0041</td>
                </tr>

                <!-- Row 2 -->
                <tr class="hover:bg-gray-50/70">
                    <td class="p-3 text-center"><input type="checkbox" class="rounded border-gray-300"></td>
                    <td class="p-3">
                        <div class="w-12 h-12 bg-gray-100 rounded border border-gray-200 flex items-center justify-center">
                            <i class="fa-regular fa-image text-gray-400 text-lg"></i>
                        </div>
                    </td>
                    <td class="p-3">
                        <button class="px-3 py-1 bg-cyan-400 hover:bg-cyan-500 text-white rounded text-xs font-medium flex items-center gap-1 shadow-sm">
                            Actions <i class="fa-solid fa-caret-down text-[10px]"></i>
                        </button>
                    </td>
                    <td class="p-3 font-medium text-gray-900">
                        HP Pavilion 15-AU624TX
                        <div class="mt-1 text-gray-500"><i class="fa-brands fa-wordpress"></i></div>
                    </td>
                    <td class="p-3">Ultimate Electronics</td>
                    <td class="p-3 font-semibold">$ 520.00</td>
                    <td class="p-3 font-semibold">$ 650.00</td>
                    <td class="p-3">30.00 Units</td>
                    <td class="p-3">Single</td>
                    <td class="p-3">-</td>
                    <td class="p-3">HP</td>
                    <td class="p-3">-</td>
                    <td class="p-3">AE0042</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection