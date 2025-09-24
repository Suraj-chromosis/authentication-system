@extends('layouts.app')

@push('styles')

<!-- Cropper.js CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">

@endpush()

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-purple-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">

        <!-- Header Section -->
        <div class="text-center mb-8">
            {{-- <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full mb-4 shadow-lg">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
            </div> --}}
            <h1 class="text-4xl font-bold text-gray-900 mb-2">Create New Product</h1>
            <p class="text-gray-600 text-lg">Add a new product to your inventory</p>
        </div>

        <!-- Form Container -->
        <div class="bg-white/70 backdrop-blur-sm rounded-2xl shadow-xl border border-white/20 overflow-hidden">
            <div class="p-8 sm:p-10">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm" class="space-y-8">
                    @csrf

                    <!-- Product Name -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-800 mb-2 transition-colors group-focus-within:text-indigo-600">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                                Product Name
                                <span class="text-red-500 ml-1">*</span>
                            </span>
                        </label>
                        <input
                            type="text"
                            name="product_name"
                            class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white/50 backdrop-blur-sm
                                   focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 focus:outline-none
                                   transition-all duration-200 placeholder-gray-400 text-gray-900
                                   hover:border-gray-300 hover:shadow-md"
                            placeholder="Enter product name"
                            required
                        >
                        <span class="text-red-500 text-sm error mt-1 block opacity-0 transition-opacity"></span>
                    </div>

                    <!-- Price and SKU Row -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <!-- Price -->
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-800 mb-2 transition-colors group-focus-within:text-indigo-600">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                    Price
                                    <span class="text-red-500 ml-1">*</span>
                                </span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                   <span class="text-gray-500 font-medium">₹</span>
                                </div>
                                <input
                                    type="number"
                                    name="price"
                                    step="0.01"
                                    class="w-full pl-8 pr-4 py-3 rounded-xl border-2 border-gray-200 bg-white/50 backdrop-blur-sm
                                           focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 focus:outline-none
                                           transition-all duration-200 placeholder-gray-400 text-gray-900
                                           hover:border-gray-300 hover:shadow-md"
                                    placeholder="0.00"
                                    required
                                >
                            </div>
                            <span class="text-red-500 text-sm error mt-1 block opacity-0 transition-opacity"></span>
                        </div>

                        <!-- SKU -->
                        <div class="group">
                            <label class="block text-sm font-semibold text-gray-800 mb-2 transition-colors group-focus-within:text-indigo-600">
                                <span class="flex items-center">
                                    <svg class="w-4 h-4 mr-2 text-gray-500 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                                    </svg>
                                    SKU
                                    <span class="text-red-500 ml-1">*</span>
                                </span>
                            </label>
                            <input
                                type="text"
                                name="sku"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white/50 backdrop-blur-sm
                                       focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 focus:outline-none
                                       transition-all duration-200 placeholder-gray-400 text-gray-900
                                       hover:border-gray-300 hover:shadow-md"
                                placeholder="e.g., SKU-001"
                                required
                            >
                            <span class="text-red-500 text-sm error mt-1 block opacity-0 transition-opacity"></span>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-800 mb-2 transition-colors group-focus-within:text-indigo-600">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                Status
                                <span class="text-red-500 ml-1">*</span>
                            </span>
                        </label>
                        <div class="relative">
                            <select
                                name="status"
                                class="w-full px-4 py-3 rounded-xl border-2 border-gray-200 bg-white/50 backdrop-blur-sm
                                       focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/20 focus:outline-none
                                       transition-all duration-200 text-gray-900 appearance-none cursor-pointer
                                       hover:border-gray-300 hover:shadow-md"
                                required
                            >
                                <option value="" class="text-gray-400">Select status</option>
                                <option value="active" class="text-gray-900">✅ Active</option>
                                <option value="inactive" class="text-gray-900">⏸️ Inactive</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                        <span class="text-red-500 text-sm error mt-1 block opacity-0 transition-opacity"></span>
                    </div>

                    <!-- Image Upload -->
                    <div class="group">
                        <label class="block text-sm font-semibold text-gray-800 mb-2 transition-colors group-focus-within:text-indigo-600">
                            <span class="flex items-center">
                                <svg class="w-4 h-4 mr-2 text-gray-500 group-focus-within:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                                Product Images
                                <span class="text-gray-500 text-xs ml-2">(Optional)</span>
                            </span>
                        </label>

                        <!-- Upload Area -->
                        <div class="relative">
                            <input
                                type="file"
                                id="imageInput"
                                name="image[]"
                                accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                multiple
                            >
                            <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center bg-white/30 backdrop-blur-sm
                                        hover:border-indigo-400 hover:bg-indigo-50/50 transition-all duration-200
                                        group-focus-within:border-indigo-500 group-focus-within:bg-indigo-50/50">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-full flex items-center justify-center mb-4 shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                    </div>
                                    <p class="text-lg font-medium text-gray-700 mb-2">Click to upload images</p>
                                    <p class="text-sm text-gray-500">PNG, JPG, JPEG up to 5MB each</p>
                                    <p class="text-xs text-gray-400 mt-1">Multiple files supported</p>
                                </div>
                            </div>
                        </div>

                        <span class="text-red-500 text-sm error mt-1 block opacity-0 transition-opacity"></span>

                        <!-- File List -->
                        <div id="fileNames" class="mt-4"></div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-6">
                        <button
                            type="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold py-4 px-6 rounded-xl
                                   hover:from-indigo-700 hover:to-purple-700 focus:outline-none focus:ring-4 focus:ring-indigo-500/50
                                   transform hover:scale-[1.02] transition-all duration-200 shadow-lg hover:shadow-xl
                                   flex items-center justify-center space-x-2 text-lg"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            <span>Create Product</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Cropper Modal -->
        <div id="cropperModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white p-6 rounded-xl shadow-xl max-w-lg w-full">
                <h2 class="text-lg font-semibold mb-4">Crop Image</h2>
                <div class="w-full h-64">
                    <img id="cropperImage" class="max-w-full" alt="Crop preview">
                </div>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" onclick="closeCropper()" class="px-4 py-2 bg-gray-200 rounded">Cancel</button>
                    <button type="button" onclick="cropAndSave()" class="px-4 py-2 bg-indigo-600 text-white rounded">Crop</button>
                </div>
            </div>
        </div>

        <!-- Helper Text -->
        <div class="mt-8 text-center">
            <p class="text-gray-500 text-sm">
                Fields marked with <span class="text-red-500">*</span> are required
            </p>
        </div>
    </div>
</div>

<!-- Tailwind Modal for file size warning -->
<div id="fileSizeModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
  <div class="bg-white rounded-xl shadow-lg p-6 w-80">
    <h3 class="text-lg font-semibold mb-2">File Too Large</h3>
    <p id="fileSizeMessage" class="text-sm text-gray-600 mb-4"></p>
    <button id="fileSizeModalClose" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">OK</button>
  </div>
</div>



<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>

<script>
const input = document.getElementById('imageInput');
const fileNamesDiv = document.getElementById('fileNames');

let selectedFiles = [];   // Final files that will be submitted
let pendingFiles = [];    // Queue of files to crop
let cropper = null;

function showFileSizeModal(message) {
    const modal = document.getElementById('fileSizeModal');
    const msgEl = document.getElementById('fileSizeMessage');
    modal.classList.remove('hidden');
    msgEl.textContent = message;

    const closeBtn = document.getElementById('fileSizeModalClose');
    closeBtn.onclick = () => {
        modal.classList.add('hidden');
    };
}


// Process the next file in queue
function processNextFile() {
    if (pendingFiles.length === 0) return;

    const file = pendingFiles.shift();
    const reader = new FileReader();

    reader.onload = (e) => {
        const modal = document.getElementById("cropperModal");
        const image = document.getElementById("cropperImage");

        image.src = e.target.result;
        modal.classList.remove("hidden");

        if (cropper) cropper.destroy();

        cropper = new Cropper(image, {
            aspectRatio: NaN, // free crop
            viewMode: 1,
            autoCropArea: 1,
        });
    };

    reader.readAsDataURL(file);
}

// Crop and save the current image
function cropAndSave() {
    const canvas = cropper.getCroppedCanvas({
        maxWidth: 1000,
        maxHeight: 1000,
        imageSmoothingQuality: 'high',
    });

    canvas.toBlob((blob) => {
        const croppedFile = new File([blob], `cropped-${Date.now()}.jpg`, { type: "image/jpeg" });

        selectedFiles.push(croppedFile);
        updateInputFiles();
        renderFileList();

        closeCropper();
    }, 'image/jpeg', 0.5);
}

// Close cropper modal
function closeCropper() {
    const modal = document.getElementById("cropperModal");
    modal.classList.add("hidden");

    if (cropper) cropper.destroy();
    cropper = null;

    processNextFile(); // Continue cropping remaining files
}

// Update input's FileList with selectedFiles
function updateInputFiles() {
    const dataTransfer = new DataTransfer();
    selectedFiles.forEach(file => dataTransfer.items.add(file));
    input.files = dataTransfer.files;
}

// Render the selected file list
function renderFileList() {
    fileNamesDiv.innerHTML = "";

    if (selectedFiles.length === 0) return;

    const container = document.createElement('div');
    container.classList.add("bg-gray-50/80", "backdrop-blur-sm", "rounded-xl", "p-4", "border", "border-gray-200");

    const title = document.createElement('h4');
    title.classList.add("text-sm", "font-semibold", "text-gray-700", "mb-3", "flex", "items-center");
    title.innerHTML = `
        <svg class="w-4 h-4 mr-2 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
        </svg>
        Selected Images (${selectedFiles.length})
    `;

    const ul = document.createElement('ul');
    ul.classList.add("space-y-2");

    selectedFiles.forEach((file, index) => {
        const li = document.createElement('li');
        li.classList.add("flex", "items-center", "justify-between", "bg-white", "p-3", "rounded-lg", "shadow-sm", "border", "border-gray-100", "hover:shadow-md", "transition-shadow");

        // File info
        const fileInfo = document.createElement('div');
        fileInfo.classList.add("flex", "items-center", "space-x-3");

        const fileIcon = document.createElement('div');
        fileIcon.classList.add("w-8", "h-8", "bg-gradient-to-r", "from-green-400", "to-blue-500", "rounded-lg", "flex", "items-center", "justify-center", "flex-shrink-0");
        fileIcon.innerHTML = `
            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        `;

        const fileDetails = document.createElement('div');
        const fileName = document.createElement('span');
        fileName.classList.add("text-sm", "font-medium", "text-gray-700", "block");
        fileName.textContent = file.name;

        const fileSize = document.createElement('span');
        fileSize.classList.add("text-xs", "text-gray-500");
        fileSize.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;

        fileDetails.appendChild(fileName);
        fileDetails.appendChild(fileSize);
        fileInfo.appendChild(fileIcon);
        fileInfo.appendChild(fileDetails);

        // Remove button
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.classList.add("text-red-500", "hover:text-red-700", "hover:bg-red-50", "p-2", "rounded-lg", "transition-all", "duration-200", "flex-shrink-0");
        btn.innerHTML = `
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
            </svg>
        `;
        btn.onclick = () => {
            selectedFiles.splice(index, 1);
            updateInputFiles();
            renderFileList();
        };

        li.appendChild(fileInfo);
        li.appendChild(btn);
        ul.appendChild(li);
    });

    container.appendChild(title);
    container.appendChild(ul);
    fileNamesDiv.appendChild(container);
}

// Smooth form load animation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('productForm');
    form.style.opacity = '0';
    form.style.transform = 'translateY(20px)';

    setTimeout(() => {
        form.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        form.style.opacity = '1';
        form.style.transform = 'translateY(0)';
    }, 100);
});

// Input validation
document.querySelectorAll("#productForm input, #productForm select").forEach(el => {
    el.addEventListener("blur", function () {
        let errorSpan = this.closest(".group")?.querySelector(".error");
        if (!errorSpan) return;

        errorSpan.textContent = "";
        errorSpan.classList.add("opacity-0");

        if (this.hasAttribute("required") && !String(this.value).trim()) {
            errorSpan.textContent = this.name.replace("_", " ") + " is required";
            errorSpan.classList.remove("opacity-0");
            return;
        }

        if (this.name === "price" && this.value !== "" && parseFloat(this.value) < 0) {
            errorSpan.textContent = "Price must be a positive number";
            errorSpan.classList.remove("opacity-0");
        }
    });
});

const MAX_FILE_SIZE_MB = 5; // 5 MB

input.addEventListener('change', (e) => {
    const files = Array.from(e.target.files);

    files.forEach(file => {
        const fileSizeMB = file.size / 1024 / 1024;

        if (fileSizeMB > MAX_FILE_SIZE_MB) {
           showFileSizeModal(`File "${file.name}" is too large (${fileSizeMB.toFixed(2)} MB). Maximum allowed size is ${MAX_FILE_SIZE_MB} MB.`);
        } else {
            pendingFiles.push(file);
        }
    });

    if (!cropper) processNextFile();
});

</script>

@endsection
