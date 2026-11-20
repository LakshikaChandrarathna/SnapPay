@extends('layout.master')

@section('page_heading', 'Quotations')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Quotations</h3>
            <p class="text-xs text-gray-500 mt-0.5">Create and manage price estimates for customers.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-4">
                <h4 class="text-base font-bold text-[#203a5b] border-b border-gray-100 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-file-invoice text-sm"></i> New Quotation
                </h4>
                
                <form class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Customer *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="walk-in">Walk-in Customer</option>
                                <option value="1">Kamal Perera</option>
                                <option value="2">Nimal Silva</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Date *</label>
                            <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Search Product to Add</label>
                        <div class="relative">
                            <input type="text" placeholder="Scan Barcode or Type Product Name..." class="w-full px-3 py-2 pl-10 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-white">
                            <i class="fa-solid fa-barcode absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-100 text-[#203a5b] font-semibold border-b">
                                <tr>
                                    <th class="p-3">Product</th>
                                    <th class="p-3 text-center">Qty</th>
                                    <th class="p-3 text-right">Unit Price</th>
                                    <th class="p-3 text-right">Total</th>
                                    <th class="p-3 text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr>
                                    <td class="p-3 font-medium">High Quality Purple Sand Disc</td>
                                    <td class="p-3 text-center">
                                        <input type="number" value="2" class="w-12 text-center border rounded py-0.5">
                                    </td>
                                    <td class="p-3 text-right">Rs. 400.00</td>
                                    <td class="p-3 text-right font-semibold">Rs. 800.00</td>
                                    <td class="p-3 text-center">
                                        <button class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <div class="text-base font-bold text-[#203a5b]">
                            Grand Total: <span class="text-lg">Rs. 800.00</span>
                        </div>
                        <button type="submit" class="px-5 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Save Quotation
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm space-y-3">
                <h4 class="text-sm font-bold text-[#203a5b] border-b border-gray-100 pb-2">
                    Recent Quotations
                </h4>
                
                <input type="text" placeholder="Search quotation..." class="w-full px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b]">

                <div class="space-y-2 max-h-[400px] overflow-y-auto pr-1">
                    
                    <div class="p-3 border border-gray-100 bg-gray-50/50 rounded-lg flex flex-col gap-1 hover:border-[#203a5b]/30 transition-all">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-xs text-[#203a5b]">QT-0024</span>
                            <span class="text-[10px] text-gray-400">2026-06-25</span>
                        </div>
                        <div class="text-xs text-gray-600 font-medium">Walk-in Customer</div>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs font-bold text-[#203a5b]">Rs. 1,450.00</span>
                            <div class="flex gap-1">
                                <button class="p-1 text-blue-600 hover:bg-blue-50 rounded" title="Print / PDF"><i class="fa-solid fa-print text-xs"></i></button>
                                <button class="p-1 text-green-600 hover:bg-green-50 rounded" title="Convert to POS Sale"><i class="fa-solid fa-cart-plus text-xs"></i></button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection