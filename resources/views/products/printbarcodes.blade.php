@extends('layout.master')


@section('page_heading', 'Dashboard Overview')

@section('content')
<div class="space-y-6 max-w-4xl mx-auto">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-[#203a5b]">Print Barcodes</h1>
        <p class="text-sm text-gray-500 mt-1">Select products and generate barcodes for printing labels.</p>
    </div>

    <!-- Product Search Box -->
    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1.5">Search & Add Product</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-gray-400">
                    <i class="fa-solid fa-barcode text-sm"></i>
                </span>
                <input type="text" placeholder="Scan barcode or type product name/SKU..." 
                    class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
            </div>
        </div>

        <!-- Table for Selected Products to Print -->
        <div class="border border-gray-100 rounded-lg overflow-hidden">
            <table class="w-full text-left text-sm whitespace-nowrap">
                <thead class="bg-gray-50 text-[#203a5b] font-semibold">
                    <tr>
                        <th class="p-3">Product Name</th>
                        <th class="p-3">Code</th>
                        <th class="p-3 w-32 text-center">Quantity</th>
                        <th class="p-3 w-16 text-center">Remove</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <!-- Sample Selected Item -->
                    <tr>
                        <td class="p-3 font-medium text-gray-800">Coca Cola 500ml</td>
                        <td class="p-3 text-gray-500">BEV-CC-050</td>
                        <td class="p-3">
                            <input type="number" value="10" class="w-20 mx-auto block px-2 py-1 text-center border border-gray-200 rounded focus:outline-none focus:border-[#203a5b]">
                        </td>
                        <td class="p-3 text-center">
                            <button class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print Settings Options -->
    <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
        <h3 class="text-base font-semibold text-[#203a5b]">Print Layout Style</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Paper Sheet Style</label>
                <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm bg-gray-50 focus:outline-none">
                    <option>40 per sheet (A4) (32.5mm x 20mm)</option>
                    <option>30 per sheet (A4) (70mm x 32.5mm)</option>
                    <option>Continuous Roll (Thermal Paper)</option>
                </select>
            </div>
            <div class="flex items-end gap-4 h-full pb-1">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" checked class="rounded text-[#203a5b] focus:ring-[#203a5b]">
                    <span>Show Product Name</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" checked class="rounded text-[#203a5b] focus:ring-[#203a5b]">
                    <span>Show Price</span>
                </label>
            </div>
        </div>

        <!-- Action Button -->
        <div class="pt-4 border-t border-gray-100 flex justify-end">
            <button class="px-6 py-2.5 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg font-medium text-sm transition-all shadow-md flex items-center gap-2">
                <i class="fa-solid fa-print"></i> Generate & Print Barcodes
            </button>
        </div>
    </div>
</div>
@endsection