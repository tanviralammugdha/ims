@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-2 text-primary">Edit Item & Update Stock</h2>
    <p class="mb-4 text-muted">Item: **{{ $item->name }}** | Current Stock: **{{ $item->stock_quantity }}**</p>
    
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm" role="alert">
            <h4 class="alert-heading">Validation Errors:</h4>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <div class="row">
        {{-- 1. Item Details Update Form --}}
        <div class="col-md-6 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-edit me-2"></i> Update Item Details
                </div>
                <div class="card-body">
                    {{-- Added ID and enctype for image upload --}}
                    <form id="updateDetailsForm" action="{{ route('items.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="name" class="form-label font-weight-bold">Item Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="unit_price" class="form-label font-weight-bold">Unit Price</label>
                            <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" value="{{ old('unit_price', $item->unit_price) }}" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label font-weight-bold">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $item->description) }}</textarea>
                        </div>

                        {{-- Image Display --}}
                        @if ($item->image_path)
                            <div class="mb-3">
                                <label class="form-label d-block font-weight-bold">Current Image:</label>
                                {{-- Assuming images are accessed via the 'storage' symlink --}}
                                <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->name }} image" class="img-thumbnail mb-2" style="max-width: 150px; height: auto;">
                                <small class="form-text text-muted">A new image upload will replace this one.</small>
                            </div>
                        @endif

                        {{-- Image Upload Trigger --}}
                        <div class="mb-3">
                            <label for="image_selector" class="form-label font-weight-bold">New Image (Click to Crop)</label>
                            {{-- This input is for selection only and triggers the modal --}}
                            <input type="file" class="form-control" 
                                   id="image_selector" accept="image/*" onchange="openCropModal(event)">
                            
                            {{-- Hidden input field that will carry the actual cropped image data --}}
                            <input type="hidden" name="image" id="cropped_image_data">

                            {{-- Preview of the final cropped image --}}
                            <div id="image_preview_container" class="mt-2" style="display: none;">
                                <p class="form-text text-muted mb-1">New Image Preview:</p>
                                <img id="image_preview" class="img-thumbnail" style="max-width: 150px; height: auto;">
                            </div>

                            @error('image')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>


                        <button type="submit" class="btn btn-success w-100 mt-3">Update Details</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- 2. Add Stock Form (Restock) --}}
        <div class="col-md-6 mb-4">
            <div class="card bg-light shadow-sm h-100">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-cubes me-2"></i> Restock / Purchase Items
                </div>
                <div class="card-body">
                    <form action="{{ route('items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        {{-- Hidden field to distinguish stock update from detail update --}}
                        <input type="hidden" name="action_type" value="add_stock"> 

                        <div class="mb-3">
                            <label for="add_quantity" class="form-label font-weight-bold">Quantity to Add</label>
                            <input type="number" class="form-control" id="add_quantity" name="add_quantity" required min="1" value="1">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Add Stock</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <a href="{{ route('items.index') }}" class="btn btn-secondary mt-3">Go Back to Inventory List</a>
</div>

{{-- -------------------------------------------------------------------------- --}}
{{-- CROPPING MODAL STRUCTURE (Uses custom CSS for cleaner structure) --}}
{{-- -------------------------------------------------------------------------- --}}
<div id="cropModal" class="custom-modal">
    <div class="custom-modal-content">
        <h3 class="mb-3">Crop Item Image</h3>
        
        {{-- Cropper Container --}}
        <div class="cropper-container mb-3">
            <img id="imageToCrop">
        </div>
        
        <div class="d-flex justify-content-between gap-2">
            <button id="cropButton" type="button" class="btn btn-primary w-100">Crop and Confirm</button>
            <button id="cancelCrop" type="button" class="btn btn-danger w-100">Cancel</button>
        </div>
    </div>
</div>

{{-- -------------------------------------------------------------------------- --}}
{{-- CDN and SCRIPT --}}
{{-- -------------------------------------------------------------------------- --}}

{{-- Custom CSS for modal --}}
<style>
    /* Ensure Font Awesome (or similar icon library) is available for the icons */
    @import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css');

    /* Custom Modal Styling */
    .custom-modal {
        display: none; 
        position: fixed; 
        z-index: 1000; 
        left: 0; 
        top: 0; 
        width: 100%; 
        height: 100%; 
        overflow: auto; 
        background-color: rgba(0,0,0,0.8);
        padding: 20px;
        box-sizing: border-box;
    }

    .custom-modal-content {
        background-color: #fefefe; 
        margin: 5vh auto; /* Center content vertically */
        padding: 20px; 
        border-radius: 8px; 
        box-shadow: 0 5px 15px rgba(0,0,0,0.5);
        width: 100%; 
        max-width: 800px; /* Max width for large screens */
    }
    
    .cropper-container {
        max-height: 500px; 
        overflow: hidden; 
        background-color: #333; 
    }

    #imageToCrop {
        max-width: 100%; 
        display: block;
    }
</style>

{{-- Cropper.js CSS --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css" xintegrity="sha512-V1RK094/sHlG1uE2pXo47/vH/x3z9f6D3e8kE/hV8CgJgNq41K9+G6q9k01K6+x5p4/y4P6q+w==" crossorigin="anonymous" referrerpolicy="no-referrer" />

{{-- Cropper.js JS --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js" xintegrity="sha512-Y45PIR2U+eS2l8XWw5Q+4z8K7sBw+o0G/jQfGq3x4+f9+u6z3/0EwW5zD2I6z/2d9Vp8d2w6t0/3f+5+0w+v6Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

<script>
    let cropper;
    const cropModal = document.getElementById('cropModal');
    const imageToCrop = document.getElementById('imageToCrop');
    const imagePreview = document.getElementById('image_preview');
    const imagePreviewContainer = document.getElementById('image_preview_container');
    const cropButton = document.getElementById('cropButton');
    const cancelCrop = document.getElementById('cancelCrop');
    const itemForm = document.getElementById('updateDetailsForm'); // Changed reference to the details form

    // Function to open the cropping modal
    function openCropModal(e) {
        const file = e.target.files[0];

        if (file) {
            // Read the file and display it in the modal
            const reader = new FileReader();
            reader.onload = function(event) {
                imageToCrop.src = event.target.result;
                cropModal.style.display = 'block';

                // Destroy existing cropper instance if it exists
                if (cropper) {
                    cropper.destroy();
                }

                // Initialize Cropper.js
                cropper = new Cropper(imageToCrop, {
                    // Aspect ratio matches the 800x600 fit used in the controller
                    aspectRatio: 800 / 600, 
                    viewMode: 1, 
                    preview: '.preview'
                });
            };
            reader.readAsDataURL(file);
        }
    }

    // Handle Crop and Confirm button click
    cropButton.addEventListener('click', function() {
        if (!cropper) return;

        // Get the cropped image as a File object via canvas.toBlob
        const canvas = cropper.getCroppedCanvas({
            width: 800, // Client-side crop target width
            height: 600, // Client-side crop target height
            fillColor: '#fff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        canvas.toBlob(function(blob) {
            // Create a File object from the blob. 
            const croppedFile = new File([blob], "cropped_image.jpg", {
                type: 'image/jpeg',
                lastModified: Date.now()
            });

            // Store the File object globally to be used during form submission
            window.croppedFile = croppedFile; 

            // Update the preview image source
            imagePreview.src = URL.createObjectURL(croppedFile);
            imagePreviewContainer.style.display = 'block';

            // Close the modal
            cropModal.style.display = 'none';

        }, 'image/jpeg', 0.9); // Quality 90%
    });

    // Handle Cancel button click
    cancelCrop.addEventListener('click', function() {
        if (cropper) {
            cropper.destroy();
        }
        cropModal.style.display = 'none';
        document.getElementById('image_selector').value = ''; // Clear file selection
        window.croppedFile = null; // Clear cropped file data
    });
    
    // Intercept form submission to add the cropped file (only if a new image was cropped)
    itemForm.addEventListener('submit', function(e) {
        // If a new cropped file exists, we must manually create a FormData object to send it.
        if (window.croppedFile) {
            e.preventDefault(); // Stop default form submission

            const formData = new FormData(this);
            
            // Remove any old 'image' data and append the new cropped File object
            formData.delete('image');
            formData.append('image', window.croppedFile, 'cropped_image.jpg');

            // Send the request using fetch API
            fetch(this.action, {
                method: this.method,
                body: formData,
                headers: {
                    // Added X-Requested-With header to properly simulate an AJAX submission for Laravel
                    'X-Requested-With': 'XMLHttpRequest', 
                },
            }).then(response => {
                // Laravel typically redirects after a successful update (302) or returns JSON for validation errors (422).
                if (response.redirected || response.ok) {
                    // Follow the redirect (or reload for success message)
                    window.location.href = response.url;
                } else if (response.status === 422) {
                    // Handle validation failure (422 Unprocessable Entity)
                    response.json().then(data => {
                        console.error('Validation Errors:', data.errors);
                        
                        // Display detailed errors in an alert box
                        let errorMsg = "Update failed due to validation errors:\n";
                        for (const key in data.errors) {
                            errorMsg += `- ${data.errors[key].join(', ')}\n`;
                        }
                        alert(errorMsg);
                    }).catch(err => {
                         // Fallback for non-JSON 422 error
                        alert("Update failed. Server validation error (422). Check console for details.");
                        console.error('JSON parsing failed:', err);
                    });
                } else {
                    // Handle other HTTP errors (500, 403, etc.)
                    alert("Update failed. Server returned status: " + response.status + ". Check console for details.");
                    console.error('Submission failed with status:', response.status);
                }
            }).catch(error => {
                alert("An unexpected network error occurred during upload/update.");
                console.error('Fetch Error:', error);
            });
            
        } else {
             // If no new image was selected/cropped, allow normal form submission.
            return true;
        }
    });

</script>
@endsection
