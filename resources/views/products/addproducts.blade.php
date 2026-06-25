<div class="space-y-6 max-w-5xl mx-auto">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-[#203a5b]">Add New Product</h1>
        <p class="text-sm text-gray-500 mt-1">Create a new product item in your inventory.</p>
    </div>

    <!-- Form Start -->
    <form class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Left Side: Product Information (Takes 2 columns) -->
            <div class="md:col-span-2 space-y-6">
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2">General Information</h3>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Product Name *</label>
                        <input type="text" placeholder="e.g. Anchor Milk Powder 400g" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Code / SKU *</label>
                            <input type="text" placeholder="e.g. MILK-AN-400" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Barcode Symbology *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option>Code 128</option>
                                <option>EAN-13</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Category *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="">Select Category</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Brand</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="">Select Brand</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Unit *</label>
                            <select class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b] bg-gray-50">
                                <option value="">Select Unit</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2">Pricing & Stock</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Cost *</label>
                            <input type="number" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Product Price *</label>
                            <input type="number" placeholder="0.00" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Alert Quantity</label>
                            <input type="number" placeholder="10" class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:border-[#203a5b]">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Product Image Upload & Actions (Takes 1 column) -->
            <div class="space-y-6">
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm space-y-4">
                    <h3 class="text-base font-semibold text-[#203a5b] border-b border-gray-100 pb-2">Product Image</h3>
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-6 text-center hover:border-[#203a5b]/50 transition-colors cursor-pointer">
                        <i class="fa-solid fa-cloud-arrow-up text-3xl text-gray-400 mb-2"></i>
                        <p class="text-sm font-medium text-gray-700">Click to upload image</p>
                        <p class="text-xs text-gray-400 mt-1">PNG, JPG up to 2MB</p>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button type="button" class="flex-1 px-4 py-2.5 border border-gray-200 rounded-lg text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">Cancel</button>
                    <button type="submit" class="flex-1 px-4 py-2.5 bg-[#203a5b] hover:bg-[#203a5b]/90 text-white rounded-lg text-sm font-medium shadow-md shadow-[#203a5b]/10 transition-colors">Save Product</button>
                </div>
            </div>

        </div>
    </form>
</div>