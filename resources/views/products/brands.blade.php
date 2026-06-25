@extends('layout.master')


@section('page_heading', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left: Add New Brand Form -->
    <div>
        <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4 sticky top-6">
            <div>
                <h3 class="text-lg font-bold text-[#203a5b]">Add Brand</h3>
                <p class="text-xs text-gray-500 mt-0.5">Manage item manufacturer brands.</p>
            </div>
            <form class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Brand Name *</label>
                    <input type="text" placeholder="e.g. Samsung" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Brand Image</label>
                    <input type="file" class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-gray-100 file:text-[#203a5b] hover:file:bg-gray-200">
                </div>
                <button type="submit" class="w-full px-4 py-2 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium transition-colors">Save Brand</button>
            </form>
        </div>
    </div>

    <!-- Right: Brands Table -->
    <div class="lg:col-span-2 space-y-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
            <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                <h3 class="font-bold text-[#203a5b]">Brand List</h3>
                <input type="text" placeholder="Search brands..." class="px-3 py-1.5 border border-gray-200 rounded-lg text-xs focus:outline-none focus:border-[#203a5b] w-48">
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-sm">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200 text-[#203a5b] font-semibold">
                            <th class="p-4 w-16 text-center">Logo</th>
                            <th class="p-4">Brand Name</th>
                            <th class="p-4 text-center w-24">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-2 text-center">
                                <div class="w-8 h-8 rounded bg-gray-100 flex items-center justify-center border mx-auto text-gray-400"><i class="fa-solid fa-flag text-xs"></i></div>
                            </td>
                            <td class="p-4 font-medium text-[#203a5b]">Samsung</td>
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