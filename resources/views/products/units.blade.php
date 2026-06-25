@extends('layout.master')


@section('page_heading', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Add New Unit Form -->
    <div>
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4 sticky top-6">
            <div>
                <h3 class="text-lg font-bold text-[#203a5b]">Add Unit</h3>
                <p class="text-xs text-gray-500 mt-0.5">Define measuring units for items.</p>
            </div>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unit Name *</label>
                    <input type="text" placeholder="e.g. Kilogram" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Short Name *</label>
                    <input type="text" placeholder="e.g. Kg" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors">Save Unit</button>
            </form>
        </div>
    </div>

    <!-- Right: Units Table -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-100">
                <h3 class="font-bold text-[#203a5b]">Unit List</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[#203a5b] font-semibold">
                            <th class="p-4">Unit Name</th>
                            <th class="p-4">Short Name</th>
                            <th class="p-4 text-center w-24">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-4 font-medium text-[#203a5b]">Piece</td>
                            <td class="p-4 text-gray-500 font-mono">Pcs</td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <button class="p-1 text-blue-600 hover:bg-blue-50 rounded"><i class="fa-solid fa-pen"></i></button>
                                    <button class="p-1 text-red-600 hover:bg-red-50 rounded"><i class="fa-solid fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection