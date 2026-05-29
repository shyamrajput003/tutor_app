<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if (session('success'))
            showNotify("{{ session('success') }}", "success");
        @endif

        @if (session('error'))
            showNotify("{{ session('error') }}", "danger");
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                showNotify("{{ $error }}", "danger");
            @endforeach
        @endif
    });

    function showNotify(message, type) {
        $.notify({
            icon: 'fa fa-bell-o',
            message: message
        }, {
            type: type,
            allow_dismiss: true,
            delay: 5000,
            showProgressbar: true,
            timer: 300,
            animate: {
                enter: 'animated fadeInDown',
                exit: 'animated fadeOutUp'
            },
            placement: {
                from: "top",
                align: "right"
            },
            offset: {
                x: 30,
                y: 60
            },
            z_index: 9999
        });
    }
</script>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="delete_record" tabindex="-1" role="dialog">
   <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
         <div class="modal-body">
            <div class="text-center">
               <div class="avatar avatar-xl bg-danger-light rounded-circle mb-3">
                  <i class="ti ti-trash-x fs-36 text-danger"></i>
               </div>
               <h4 class="mb-2">Remove Data?</h4>
               <p class="mb-0">Are you sure you want to delete <br> the selected record? This action cannot be undone.</p>
               <div class="d-flex align-items-center justify-content-center mt-4">
                  <button class="btn btn-light me-2" data-bs-dismiss="modal">Cancel</button>
                  <button id="confirm-delete" class="btn btn-danger">Yes, Delete it</button>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>

<script>
    function showDeleteConfirmation(pagename, itemId) {
    // Show the modal
    const modal = new bootstrap.Modal(document.getElementById('delete_record'));
    modal.show();

    // Attach click event to confirm delete button
    document.getElementById('confirm-delete').onclick = function () {
        if (pagename === 'category') {
            window.location.href = "/admin/delete-category/" + itemId;
        }else if(pagename === 'brand') {
            window.location.href = "/admin/vehicle-management/delete-brand/" + itemId;
        }else if(pagename === 'subcategory') {
            window.location.href = "/admin/delete-subcategory/" + itemId;
        }else if(pagename === 'product') {
            window.location.href = "/admin/delete-product/" + itemId;
        }else if(pagename === 'cms_pages') {
            window.location.href = "/admin/delete-cms-pages/" + itemId;
        }else if(pagename === 'contacts') {
            window.location.href = "/admin/delete-inquiry/" + itemId;
        }
        // Hide the modal after confirming
        modal.hide();
    };
}
</script>


<script>
   function nextTab(tabId) {
      var tab = document.getElementById(tabId);
      var tabInstance = new bootstrap.Tab(tab);
      tabInstance.show();
   }
   
   function prevTab(tabId) {
      var tab = document.getElementById(tabId);
      var tabInstance = new bootstrap.Tab(tab);
      tabInstance.show();
   }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.css">
<script>
   document.addEventListener('DOMContentLoaded', function() {
       const imageInput = document.getElementById('carImages');
       const imagePreview = document.getElementById('imagePreview');
       
       imageInput.addEventListener('change', function(e) {
           // Clear previous previews
           imagePreview.innerHTML = '';
           
           // Check if files were selected
           if (this.files && this.files.length > 0) {
               // Check file count
               if (this.files.length > 10) {
                   alert('You can only select up to 10 images');
                   this.value = '';
                   return;
               }
               
               // Process each file
               Array.from(this.files).forEach(file => {
                   // Check file size (2MB max)
                   if (file.size > 2 * 1024 * 1024) {
                       alert(`File "${file.name}" is too large (max 2MB)`);
                       return;
                   }
                   
                   // Check file type
                   if (!file.type.match('image.*')) {
                       alert(`File "${file.name}" is not an image`);
                       return;
                   }
                   
                   // Create preview
                   const reader = new FileReader();
                   reader.onload = function(e) {
                       const previewId = 'preview-' + Math.random().toString(36).substr(2, 9);
                       const previewHtml = `
                           <div class="col-xxl-2 col-xl-3 col-md-4 col-6 image-preview-item" id="${previewId}">
                               <div class="card">
                                   <img src="${e.target.result}" class="card-img-top" alt="Car image">
                                   <button type="button" class="btn btn-sm btn-danger remove-image" onclick="removePreview('${previewId}')">
                                       <i class="fas fa-times"></i>
                                   </button>
                               </div>
                           </div>`;
                       imagePreview.insertAdjacentHTML('beforeend', previewHtml);
                   };
                   reader.readAsDataURL(file);
               });
           }
       });
   });
   
   function removePreview(id) {
       const element = document.getElementById(id);
       if (element) {
           element.remove();
       }
   }
   
   function switchTab(tabId) {
       const tab = document.getElementById(tabId);
       const tabInstance = new bootstrap.Tab(tab);
       tabInstance.show();
   }
</script>

<script>
    // Image Preview Functionality
    document.getElementById('product_images').addEventListener('change', function(event) {
        const previewContainer = document.getElementById('image-preview');
        previewContainer.innerHTML = ''; // Clear previous previews
        
        const files = event.target.files;
        const maxFiles = 5;
        
        // Limit to 5 files
        if (files.length > maxFiles) {
            alert(`You can upload maximum ${maxFiles} images`);
            this.value = '';
            return;
        }
        
        // Display preview for each selected file
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            if (!file.type.match('image.*')) {
                continue;
            }
            
            const reader = new FileReader();
            
            reader.onload = (function(file) {
                return function(e) {
                    const colDiv = document.createElement('div');
                    colDiv.className = 'col-md-3 mb-3';
                    colDiv.innerHTML = `
                        <div class="image-thumbnail position-relative">
                            <img src="${e.target.result}" class="img-fluid rounded" style="height: 120px; width: 100%; object-fit: cover;">
                            <button type="button" class="btn btn-danger btn-sm remove-image" 
                                    style="position: absolute; top: 5px; right: 5px;">
                                <i class="fa fa-times"></i>
                            </button>
                            <span class="badge bg-secondary position-absolute bottom-0 end-0">${i+1}</span>
                        </div>
                    `;
                    previewContainer.appendChild(colDiv);
                };
            })(file);
            
            reader.readAsDataURL(file);
        }
    });

    // Remove image button functionality
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-image')) {
            const thumbnail = e.target.closest('.col-md-3');
            thumbnail.remove();
            
            // Update the file input (complex operation)
            const input = document.getElementById('product_images');
            const files = input.files;
            const newFiles = new DataTransfer();
            
            // Create array of remaining files
            const thumbnails = document.querySelectorAll('.image-thumbnail');
            const remainingIndices = Array.from(thumbnails).map(thumb => 
                parseInt(thumb.querySelector('.badge').textContent) - 1
            );
            
            // Add remaining files to new FileList
            for (let i = 0; i < files.length; i++) {
                if (remainingIndices.includes(i)) {
                    newFiles.items.add(files[i]);
                }
            }
            
            // Update the file input
            input.files = newFiles.files;
        }
    });
</script>

<script>
   // Generate Product Code
   document.getElementById('generate-code').addEventListener('click', function() {
       const randomCode = 'PRD-' + Math.floor(100000 + Math.random() * 900000);
       document.getElementById('product_code').value = randomCode;
   });
   
   // Category-Subcategory Dependency
   document.getElementById('category_id').addEventListener('change', function() {
       const categoryId = this.value;
       const subcategorySelect = document.getElementById('subcategory_id');
       
       if (categoryId) {
           fetch(`/admin/get-subcategories?category_id=${categoryId}`)
               .then(response => response.json())
               .then(data => {
                   subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                   data.forEach(subcategory => {
                       subcategorySelect.innerHTML += `<option value="${subcategory.id}">${subcategory.name}</option>`;
                   });
                   subcategorySelect.disabled = false;
               });
       } else {
           subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
           subcategorySelect.disabled = true;
       }
   });
   
   // Auto-generate Slug
   document.getElementById('name').addEventListener('input', function() {
       const slug = this.value.toLowerCase()
           .replace(/ /g, '-')
           .replace(/[^\w-]+/g, '');
       document.getElementById('slug').value = slug;
   });
   
   // Initialize CKEditor
   CKEDITOR.replace('description');
</script>

<!-- Add this modal at the bottom of your page -->
<div class="modal fade" id="imageGalleryModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Product Images</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-indicators" id="carousel-indicators">
                        <!-- Indicators will be added dynamically -->
                    </div>
                    <div class="carousel-inner" id="carousel-inner">
                        <!-- Slides will be added dynamically -->
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
                <div class="row mt-3" id="thumbnail-container">
                    <!-- Thumbnails will be added dynamically -->
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
   // Function to show images in modal
   function showImages(productId) {
      // Fetch product images via AJAX
      fetch(`/admin/get-product-images/${productId}`)
         .then(response => response.json())
         .then(images => {
               if(images.length > 0) {
                  const carouselInner = document.getElementById('carousel-inner');
                  const carouselIndicators = document.getElementById('carousel-indicators');
                  const thumbnailContainer = document.getElementById('thumbnail-container');
                  
                  // Clear previous content
                  carouselInner.innerHTML = '';
                  carouselIndicators.innerHTML = '';
                  thumbnailContainer.innerHTML = '';
                  
                  // Add images to carousel
                  images.forEach((image, index) => {
                     // Add carousel item
                     const carouselItem = document.createElement('div');
                     carouselItem.className = `carousel-item ${index === 0 ? 'active' : ''}`;
                     carouselItem.innerHTML = `
                           <img src="${image.url}" class="d-block w-100" style="max-height: 500px; object-fit: contain;" alt="Product Image">
                           <div class="carousel-caption d-none d-md-block">
                              <p class="mb-0">Image ${index + 1} of ${images.length}</p>
                           </div>
                     `;
                     carouselInner.appendChild(carouselItem);
                     
                     // Add indicator
                     const indicator = document.createElement('button');
                     indicator.type = 'button';
                     indicator.dataset.bsTarget = '#carouselExampleIndicators';
                     indicator.dataset.bsSlideTo = index;
                     indicator.className = index === 0 ? 'active' : '';
                     indicator.setAttribute('aria-current', index === 0 ? 'true' : 'false');
                     indicator.setAttribute('aria-label', `Slide ${index + 1}`);
                     carouselIndicators.appendChild(indicator);
                     
                     // Add thumbnail
                     const thumbnailCol = document.createElement('div');
                     thumbnailCol.className = 'col-4 col-md-2 mb-2';
                     thumbnailCol.innerHTML = `
                           <img src="${image.url}" class="img-thumbnail cursor-pointer" 
                              style="height: 80px; width: 100%; object-fit: cover;"
                              onclick="goToSlide(${index})">
                     `;
                     thumbnailContainer.appendChild(thumbnailCol);
                  });
                  
                  // Show the modal
                  const modal = new bootstrap.Modal(document.getElementById('imageGalleryModal'));
                  modal.show();
               } else {
                  alert('No images found for this product');
               }
         })
         .catch(error => {
               console.error('Error:', error);
               alert('Error loading images');
         });
   }

   // Function to go to specific slide
   function goToSlide(index) {
      const carousel = new bootstrap.Carousel(document.getElementById('carouselExampleIndicators'));
      carousel.to(index);
   }
</script>