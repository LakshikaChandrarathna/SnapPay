@extends('layout.master')

@section('page_heading', 'Purchases')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Purchases</h3>
            <p class="text-xs text-gray-500 mt-0.5">Record and manage stock purchases from suppliers.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-4">
                <h4 class="text-base font-bold text-[#203a5b] border-b border-gray-100 pb-2 flex items-center gap-2">
                    <i class="fa-solid fa-truck-field text-sm"></i> New Purchase Order
                </h4>
                
                <form class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Supplier *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="">Select Supplier</option>
                                <option value="1">Abans PLC</option>
                                <option value="2">Unilever Sri Lanka</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Purchase Date *</label>
                            <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Purchase Status *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="received">Received (ලැබුණා)</option>
                                <option value="pending">Pending (මඟ එනවා)</option>
                                <option value="ordered">Ordered (ඇණවුම් කලා)</option>
                            </select>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-3 rounded-lg border border-gray-200">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Search Product to Restock</label>
                        <div class="relative">
                            <input type="text" placeholder="Scan Barcode or Type Product Name..." class="w-full px-3 py-2 pl-10 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-white">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>

                    <div class="border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-gray-100 text-[#203a5b] font-semibold border-b">
                                <tr>
                                    <th class="p-3">Product</th>
                                    <th class="p-3 text-center">Current Stock</th>
                                    <th class="p-3 text-center">Buying Qty</th>
                                    <th class="p-3 text-right">Cost Price</th>
                                    <th class="p-3 text-right">Total Cost</th>
                                    <th class="p-3 text-center"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 bg-white">
                                <tr>
                                    <td class="p-3">
                                        <div class="font-medium">High Quality Purple Sand Disc</div>
                                        <div class="text-[10px] text-gray-400">SKU: PSD-06</div>
                                    </td>
                                    <td class="p-3 text-center text-gray-500">25 pcs</td>
                                    <td class="p-3 text-center">
                                        <input type="number" value="50" class="w-16 text-center border rounded py-0.5">
                                    </td>
                                    <td class="p-3 text-right">Rs. 320.00</td>
                                    <td class="p-3 text-right font-semibold">Rs. 16,000.00</td>
                                    <td class="p-3 text-center">
                                        <button class="text-red-500 hover:text-red-700"><i class="fa-solid fa-trash-can"></i></button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 items-center pt-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Payment Status *</label>
                            <select class="w-1/2 px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="paid">Paid (සම්පූර්ණ මුදල් ගෙවා ඇත)</option>
                                <option value="due">Due (ණයට ලබාගන්නා ලදී)</option>
                                <option value="partial">Partial (කොටසක් ගෙවා ඇත)</option>
                            </select>
                        </div>
                        <div class="text-right text-base font-bold text-[#203a5b]">
                            Grand Total Cost: <span class="text-lg">Rs. 16,000.00</span>
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-5 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Submit Purchase
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm space-y-3">
                <h4 class="text-sm font-bold text-[#203a5b] border-b border-gray-100 pb-2">
                    Purchase History
                </h4>
                
                <input type="text" placeholder="Search supplier or bill no..." class="w-full px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b]">

                <div class="space-y-2 max-h-[450px] overflow-y-auto pr-1">
                    
                    <div class="p-3 border border-gray-100 bg-gray-50/50 rounded-lg flex flex-col gap-1 hover:border-[#203a5b]/30 transition-all">
                        <div class="flex justify-between items-center">
                            <span class="font-semibold text-xs text-[#203a5b]">PO-0089</span>
                            <span class="text-[10px] text-gray-400">2026-06-25</span>
                        </div>
                        <div class="text-xs text-gray-600 font-medium">Abans PLC</div>
                        <div class="flex justify-between items-center mt-1">
                            <span class="text-xs font-bold text-[#203a5b]">Rs. 16,000.00</span>
                            <div class="flex gap-1">
                                <span class="px-1.5 py-0.5 text-[9px] font-medium rounded bg-green-50 text-green-700 border border-green-200">Received</span>
                                <span class="px-1.5 py-0.5 text-[9px] font-medium rounded bg-blue-50 text-blue-700 border border-blue-200">Paid</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>
@endsection