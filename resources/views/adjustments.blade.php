@extends('layout.master')

@section('page_heading', 'Stock Adjustments')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Stock Adjustments</h3>
            <p class="text-xs text-gray-500 mt-0.5">Manage and track your inventory adjustments in one place.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div>
            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-4 sticky top-6">
                <div>
                    <h4 class="text-base font-bold text-[#203a5b]">Create Adjustment</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Update product stock manually.</p>
                </div>
                
                <form class="space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Date *</label>
                        <input type="date" value="{{ date('Y-m-max') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Select Product *</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="">Choose a product...</option>
                            <option value="1">Anchor Milk Powder 400g (SKU: 001 | Brand: Anchor)</option>
                            <option value="2">Purple Sand Disc 6" (SKU: 002 | Brand: 3M)</option>
                            <option value="3">Silicone Sealant (SKU: 003 | Brand: Selleys)</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Action *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="addition">Addition (+)</option>
                                <option value="subtraction">Subtraction (-)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Quantity *</label>
                            <input type="number" min="1" placeholder="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Reason *</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="damaged">Damaged Item (හානි වූ බඩු)</option>
                            <option value="expired">Expired Product (කල් ඉකුත් වූ)</option>
                            <option value="lost">Stolen / Lost (නැතිවීම්)</option>
                            <option value="error">Counting Error (ගණන් කිරීමේ වැරදි)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Remarks / Note</label>
                        <textarea rows="2" placeholder="Any extra details..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]"></textarea>
                    </div>

                    <button type="submit" class="w-full px-4 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Apply Adjustment
                    </button>
                </form>
            </div>
        </div>

        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h4 class="font-bold text-[#203a5b]">Adjustment History Log</h4>
                    <input type="text" placeholder="Search product or reference..." class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] w-full sm:w-60">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[#203a5b] font-semibold">
                                <th class="p-4 text-xs">Date</th>
                                <th class="p-4 text-xs">Product Details</th>
                                <th class="p-4 text-xs text-center">Type</th>
                                <th class="p-4 text-xs text-center">Qty</th>
                                <th class="p-4 text-xs">Reason / Remarks</th>
                                <th class="p-4 text-xs text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-xs text-gray-500">2026-06-25</td>
                                <td class="p-4">
                                    <div class="font-medium text-[#203a5b]">Anchor Milk Powder 400g</div>
                                    <div class="text-[10px] text-gray-400">SKU: MILK-AN-400 | Brand: Anchor</div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-red-50 text-red-600 border border-red-100">
                                        <i class="fa-solid fa-minus me-0.5"></i> Subtraction
                                    </span>
                                </td>
                                <td class="p-4 text-center font-semibold text-gray-700">5</td>
                                <td class="p-4">
                                    <div class="text-xs text-gray-700">Damaged Item</div>
                                    <div class="text-[10px] text-gray-400">Box wet during transport</div>
                                </td>
                                <td class="p-4 text-center">
                                    <button class="p-1 text-red-500 hover:bg-red-50 rounded transition-colors" title="Delete Log"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>

                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-xs text-gray-500">2026-06-24</td>
                                <td class="p-4">
                                    <div class="font-medium text-[#203a5b]">Purple Sand Disc 6"</div>
                                    <div class="text-[10px] text-gray-400">SKU: PSD-06 | Brand: 3M</div>
                                        </td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-green-50 text-green-600 border border-green-100">
                                        <i class="fa-solid fa-plus me-0.5"></i> Addition
                                    </span>
                                </td>
                                <td class="p-4 text-center font-semibold text-gray-700">12</td>
                                <td class="p-4">
                                    <div class="text-xs text-gray-700">Counting Error</div>
                                    <div class="text-[10px] text-gray-400">Found uncounted box under counter</div>
                                </td>
                                <td class="p-4 text-center">
                                    <button class="p-1 text-red-500 hover:bg-red-50 rounded transition-colors"><i class="fa-solid fa-trash-can"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection