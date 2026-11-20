@extends('layout.master')

@section('page_heading', 'Sales / POS')

@section('content')
<div class="h-[calc(100vh-100px)] flex flex-col md:flex-row gap-4">
    
    <!-- LEFT SIDE: Billing Cart & Calculator (Takes 40% Width) -->
    <div class="w-full md:w-[45%] bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col justify-between">
        <div class="space-y-3 flex-1 overflow-y-auto pr-1">
            <!-- Customer & Walk-in Selection -->
            <div class="flex gap-2">
                <select class="w-full px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] bg-gray-50">
                    <option value="walk-in">Walk-in Customer</option>
                    <option value="1">Kamal Perera</option>
                </select>
                <button type="button" class="px-2.5 py-1.5 bg-gray-100 text-gray-600 rounded-lg text-xs hover:bg-gray-200" title="Add New Customer">
                    <i class="fa-solid fa-user-plus"></i>
                </button>
            </div>

            <!-- Barcode / Search Box -->
            <div class="relative">
                <input type="text" placeholder="Scan Barcode or Type Product..." class="w-full px-3 py-1.5 pl-8 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b]">
                <i class="fa-solid fa-barcode absolute left-2.5 top-2.5 text-gray-400 text-xs"></i>
            </div>

            <!-- Cart Table Items -->
            <div class="border border-gray-100 rounded-lg overflow-hidden text-xs">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 text-[#203a5b] font-semibold border-b">
                        <tr>
                            <th class="p-2">Item</th>
                            <th class="p-2 text-center w-16">Qty</th>
                            <th class="p-2 text-right">Price</th>
                            <th class="p-2 text-right">Total</th>
                            <th class="p-2 text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        <!-- Sample Row 1 -->
                        <tr>
                            <td class="p-2 font-medium">Anchor Milk 400g</td>
                            <td class="p-2 text-center">
                                <input type="number" value="1" class="w-10 text-center border rounded py-0.5 text-xs">
                            </td>
                            <td class="p-2 text-right">750.00</td>
                            <td class="p-2 text-right font-semibold">750.00</td>
                            <td class="p-2 text-center">
                                <button class="text-red-400 hover:text-red-600"><i class="fa-solid fa-trash-can text-[10px]"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Billing Summary Bottom Section -->
        <div class="border-t border-gray-100 pt-3 mt-3 space-y-2 bg-white">
            <div class="flex justify-between text-xs text-gray-500">
                <span>Items Count: <span class="font-semibold text-gray-700">1 (1.00)</span></span>
                <span>Subtotal: <span class="font-semibold text-gray-700">Rs. 750.00</span></span>
            </div>
            <div class="flex justify-between text-xs text-gray-500">
                <span>Discount: <span class="font-semibold text-red-500">- Rs. 0.00</span></span>
                <span>Tax: <span class="font-semibold text-gray-700">Rs. 0.00</span></span>
            </div>
            
            <!-- Grand Total Large Display -->
            <div class="bg-gray-50 p-3 rounded-lg flex justify-between items-center border border-gray-200">
                <span class="text-xs font-bold text-gray-600">Total Payable</span>
                <span class="text-xl font-black text-[#203a5b]">Rs. 750.00</span>
            </div>

            <!-- Action / Payment Buttons -->
            <div class="grid grid-cols-2 gap-2 pt-1">
                <button type="button" class="py-2 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg text-xs transition-colors shadow-sm">
                    <i class="fa-solid fa-hand me-1"></i> Hold Bill
                </button>
                <button type="submit" class="py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg text-xs transition-colors shadow-sm flex items-center justify-center gap-1">
                    <i class="fa-solid fa-money-bill-wave"></i> Cash Payment
                </button>
            </div>
        </div>
    </div>

    <!-- RIGHT SIDE: Product Grid Selection (Takes 60% Width) -->
    <div class="w-full md:w-[55%] bg-white rounded-xl border border-gray-200 shadow-sm p-4 flex flex-col">
        <!-- Category Filter Buttons -->
        <div class="flex gap-2 overflow-x-auto pb-3 border-b border-gray-100 scrollbar-none">
            <button class="px-3 py-1 bg-[#203a5b] text-white text-xs font-medium rounded-full whitespace-nowrap">All Categories</button>
            <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium rounded-full whitespace-nowrap">Grocery</button>
            <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium rounded-full whitespace-nowrap">Hardware</button>
            <button class="px-3 py-1 bg-gray-100 hover:bg-gray-200 text-gray-600 text-xs font-medium rounded-full whitespace-nowrap">Beverages</button>
        </div>

        <!-- Products Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3 mt-3 overflow-y-auto flex-1 pr-1 max-h-[500px]">
            
            <!-- Item Card 1 -->
            <div class="border border-gray-100 p-2 rounded-xl text-center hover:border-[#203a5b]/40 bg-gray-50/50 cursor-pointer transition-all flex flex-col justify-between group">
                <div class="bg-white rounded-lg p-1 min-h-[70px] flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-box text-gray-300 text-2xl group-hover:scale-105 transition-transform"></i>
                    <!-- <img src="image-path.jpg" class="object-contain max-h-16"> -->
                </div>
                <div class="mt-2">
                    <p class="text-[11px] font-semibold text-gray-700 line-clamp-2 leading-tight">Anchor Milk Powder 400g</p>
                    <p class="text-xs font-black text-[#203a5b] mt-1">Rs. 750.00</p>
                    <p class="text-[9px] text-gray-400 font-medium">Stock: 45 pcs</p>
                </div>
            </div>

            <!-- Item Card 2 -->
            <div class="border border-gray-100 p-2 rounded-xl text-center hover:border-[#203a5b]/40 bg-gray-50/50 cursor-pointer transition-all flex flex-col justify-between group">
                <div class="bg-white rounded-lg p-1 min-h-[70px] flex items-center justify-center shadow-inner">
                    <i class="fa-solid fa-box text-gray-300 text-2xl group-hover:scale-105 transition-transform"></i>
                </div>
                <div class="mt-2">
                    <p class="text-[11px] font-semibold text-gray-700 line-clamp-2 leading-tight">Purple Sand Disc 6"</p>
                    <p class="text-xs font-black text-[#203a5b] mt-1">Rs. 400.00</p>
                    <p class="text-[9px] text-red-500 font-medium">Stock: 2 pcs</p>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection