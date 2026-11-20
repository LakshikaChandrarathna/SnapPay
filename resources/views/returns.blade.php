@extends('layout.master')

@section('page_heading', 'Returns Management')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Returns Management</h3>
            <p class="text-xs text-gray-500 mt-0.5">Manage customer sales returns and vendor purchase returns.</p>
        </div>
    </div>

    <!-- Toggle Tabs (Sale Returns / Purchase Returns) -->
    <div class="flex border-b border-gray-200 gap-2">
        <button class="px-4 py-2 text-sm font-bold border-b-2 border-[#203a5b] text-[#203a5b]">
            <i class="fa-solid fa-arrow-left-long me-1"></i> Customer Sales Returns
        </button>
        <button class="px-4 py-2 text-sm font-medium text-gray-500 hover:text-gray-700 border-b-2 border-transparent">
            <i class="fa-solid fa-arrow-right-long me-1"></i> Supplier Purchase Returns
        </button>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT SIDE: Record New Return Form (Takes 1 Column) -->
        <div>
            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-4 sticky top-6">
                <div>
                    <h4 class="text-base font-bold text-[#203a5b]">Create Return Log</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Enter details of the returned item.</p>
                </div>
                
                <form class="space-y-4">
                    <!-- Date -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Date *</label>
                        <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <!-- Search / Invoice reference -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Invoice / Reference No *</label>
                        <input type="text" placeholder="e.g. INV-0045 or PO-0089" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        <p class="text-[10px] text-gray-400 mt-1">Type the original bill number.</p>
                    </div>

                    <!-- Select Product -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Select Return Product *</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="">Choose item...</option>
                            <option value="1">Anchor Milk Powder 400g</option>
                            <option value="2">Purple Sand Disc 6"</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <!-- Quantity -->
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Return Qty *</label>
                            <input type="number" min="1" placeholder="0" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                        <!-- Refund Amount -->
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Refund Amt *</label>
                            <input type="number" step="0.01" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                    </div>

                    <!-- Return Status -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Action with Stock *</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="restock">Add Back to Stock (නැවත තොගයට එකතු කරන්න)</option>
                            <option value="waste">Waste / Damaged (කැඩී ඇත - තොගයට එපා)</option>
                        </select>
                    </div>

                    <!-- Reason -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Reason for Return</label>
                        <textarea rows="2" placeholder="e.g. Expired, Wrong size, Faulty product..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full px-4 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Save Return Record
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT SIDE: Returns History Log (Takes 2 Columns) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <!-- Search & Title Bar -->
                <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h4 class="font-bold text-[#203a5b]">Returns Log History</h4>
                    <input type="text" placeholder="Search bill no or product..." class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] w-full sm:w-60">
                </div>

                <!-- Table Container -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[#203a5b] font-semibold">
                                <th class="p-4 text-xs">Date / Ref</th>
                                <th class="p-4 text-xs">Product Details</th>
                                <th class="p-4 text-xs text-center">Qty</th>
                                <th class="p-4 text-xs text-right">Refund</th>
                                <th class="p-4 text-xs text-center">Stock Action</th>
                                <th class="p-4 text-xs">Reason</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- Sample Row 1 -->
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-xs">
                                    <div class="font-semibold text-gray-700">2026-06-25</div>
                                    <div class="text-[10px] text-gray-400">INV-0045</div>
                                </td>
                                <td class="p-4">
                                    <div class="font-medium text-[#203a5b]">Anchor Milk Powder 400g</div>
                                </td>
                                <td class="p-4 text-center font-semibold text-gray-700">1</td>
                                <td class="p-4 text-right font-medium text-gray-700">Rs. 750.00</td>
                                <td class="p-4 text-center">
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded-full bg-green-50 text-green-600 border border-green-100">
                                        Restocked
                                    </span>
                                </td>
                                <td class="p-4 text-xs text-gray-500">Wrong product purchased</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection