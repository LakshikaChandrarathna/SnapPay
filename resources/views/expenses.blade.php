@extends('layout.master')

@section('page_heading', 'Expenses')

@section('content')
<div class="space-y-6">
    <!-- Top Header -->
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-[#203a5b]">Expenses</h3>
            <p class="text-xs text-gray-500 mt-0.5">Track and manage your business operating expenses.</p>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT SIDE: Add Expense Form (1 Column) -->
        <div>
            <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-4 sticky top-6">
                <div>
                    <h4 class="text-base font-bold text-[#203a5b]">Record New Expense</h4>
                    <p class="text-xs text-gray-400 mt-0.5">Enter details of the expenditure.</p>
                </div>
                
                <form class="space-y-4">
                    <!-- Date -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Date *</label>
                        <input type="date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <!-- Expense Category (වියදම් වර්ගය) -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Expense Category *</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="">Select Category</option>
                            <option value="utilities">Utility Bills (Electricity/Water)</option>
                            <option value="rent">Rent / Lease</option>
                            <option value="salaries">Staff Salaries</option>
                            <option value="transport">Transport & Fuel</option>
                            <option value="refreshments">Tea & Refreshments</option>
                            <option value="other">Other Expenses</option>
                        </select>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Amount (Rs.) *</label>
                        <input type="number" step="0.01" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <!-- Warehouse / Branch (කිනම් ශාඛාවටද අදාළ) -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Warehouse / Location</label>
                        <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                            <option value="main">Main Shop</option>
                            <option value="warehouse">Warehouse 01</option>
                        </select>
                    </div>

                    <!-- Reference / Bill No -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Reference / Bill No</label>
                        <input type="text" placeholder="e.g. CEB-12345" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <!-- Note / Description -->
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Expense Note</label>
                        <textarea rows="2" placeholder="Brief description about the expense..." class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="w-full px-4 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors shadow-sm">
                        Save Expense
                    </button>
                </form>
            </div>
        </div>

        <!-- RIGHT SIDE: Expense History Log & Summary (Takes 2 Columns) -->
        <div class="lg:col-span-2 space-y-4">
            
            <!-- Quick Info Cards (මෙම මාසයේ මුළු වියදම පෙන්වීමට) -->
            <div class="bg-gray-50 p-4 border border-gray-200 rounded-xl flex justify-between items-center">
                <div>
                    <p class="text-xs font-medium text-gray-500">Total Expenses (This Month)</p>
                    <p class="text-2xl font-black text-[#203a5b] mt-0.5">Rs. 45,500.00</p>
                </div>
                <div class="p-3 bg-red-50 text-red-500 rounded-lg border border-red-100">
                    <i class="fa-solid fa-wallet text-xl"></i>
                </div>
            </div>

            <!-- History Table -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h4 class="font-bold text-[#203a5b]">Expense Log History</h4>
                    <input type="text" placeholder="Search expenses..." class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] w-full sm:w-60">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap text-sm">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-[#203a5b] font-semibold">
                                <th class="p-4 text-xs">Date</th>
                                <th class="p-4 text-xs">Category</th>
                                <th class="p-4 text-xs">Reference</th>
                                <th class="p-4 text-xs">Note / Remarks</th>
                                <th class="p-4 text-xs text-right">Amount</th>
                                <th class="p-4 text-xs text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <!-- Sample Row 1 -->
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-xs text-gray-500">2026-06-25</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-amber-50 text-amber-700 border border-amber-100">
                                        Utility Bills
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-medium text-gray-700">CEB-8821</td>
                                <td class="p-4 text-xs text-gray-600">Shop Electricity Bill for May</td>
                                <td class="p-4 text-right font-bold text-red-600">Rs. 12,500.00</td>
                                <td class="p-4 text-center">
                                    <button class="p-1 text-red-500 hover:bg-red-50 rounded"><i class="fa-solid fa-trash-can text-xs"></i></button>
                                </td>
                            </tr>
                            
                            <!-- Sample Row 2 -->
                            <tr class="hover:bg-gray-50/50">
                                <td class="p-4 text-xs text-gray-500">2026-06-24</td>
                                <td class="p-4">
                                    <span class="px-2 py-0.5 text-[10px] font-medium rounded bg-blue-50 text-blue-700 border border-blue-100">
                                        Transport & Fuel
                                    </span>
                                </td>
                                <td class="p-4 text-xs font-medium text-gray-700">-</td>
                                <td class="p-4 text-xs text-gray-600">Fuel for delivery bike</td>
                                <td class="p-4 text-right font-bold text-red-600">Rs. 1,500.00</td>
                                <td class="p-4 text-center">
                                    <button class="p-1 text-red-500 hover:bg-red-50 rounded"><i class="fa-solid fa-trash-can text-xs"></i></button>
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