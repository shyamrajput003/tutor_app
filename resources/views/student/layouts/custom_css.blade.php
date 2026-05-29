<style>
   /* Custom file upload styling */
   .custom-file-upload {
   border: 2px dashed #dee2e6;
   border-radius: 0.375rem;
   background: #f8f9fa;
   padding: 2rem;
   text-align: center;
   cursor: pointer;
   transition: all 0.3s;
   }
   .custom-file-upload:hover {
   border-color: #0d6efd;
   background: #f0f7ff;
   }
   .custom-file-upload input[type="file"] {
   display: none;
   }
   .upload-label i {
   font-size: 3rem;
   color: #6c757d;
   }
   .upload-label h5 {
   margin-top: 1rem;
   margin-bottom: 0.5rem;
   }
   /* Image preview styling */
   .image-preview-item {
   position: relative;
   }
   .image-preview-item .card {
   height: 100%;
   }
   .image-preview-item img {
   height: 120px;
   object-fit: cover;
   }
   .image-preview-item .remove-image {
   position: absolute;
   top: 5px;
   right: 5px;
   width: 25px;
   height: 25px;
   border-radius: 50%;
   padding: 0;
   display: flex;
   align-items: center;
   justify-content: center;
   }

   .sidebar-list.activate {
      background-color: rgb(49 205 205 / 23%);
      border-radius: 10px;
   }

   /* Optional: Add styles for the link inside the active item */
   .sidebar-list.activate .sidebar-link {
      font-weight: bold; /* Makes text bold when active */
      color: #2b5e5e; /* Darker text color for better contrast */
   }

   /* Optional: Add hover effect for the active item */
   .sidebar-list.activate:hover {
      background-color: rgba(43, 94, 94, .2); /* Slightly darker on hover */
   }
   /* Choose one of the above options */
    #data-source-1 {
        border-collapse: collapse;
        width: 100%;
    }
    #data-source-1 th, #data-source-1 td {
        border: 1px solid #dee2e6;
        padding: 8px 12px;
    }
    #data-source-1 th {
        background-color: #f8f9fa;
    }
</style>

<style>
.image-thumbnail {
    border: 1px solid #ddd;
    padding: 5px;
    border-radius: 5px;
    position: relative;
}
.image-thumbnail img {
    max-width: 100%;
}
.remove-image {
    padding: 0.15rem 0.3rem;
    font-size: 0.7rem;
}
.cke_notification {
    display: none !important;
}
.existing-image {
    position: relative;
    margin-bottom: 15px;
}
</style>

<style>
    /* Add these styles to your CSS */
    #imageGalleryModal .carousel-item img {
        max-height: 50vh;
        margin: 0 auto;
    }

    #imageGalleryModal .carousel-caption {
        background: rgba(0,0,0,0.5);
        bottom: 0;
        left: 0;
        right: 0;
        padding: 10px;
    }

    #thumbnail-container .img-thumbnail {
        transition: all 0.3s;
        border: 2px solid transparent;
    }

    #thumbnail-container .img-thumbnail:hover {
        border-color: #0d6efd;
        transform: scale(1.05);
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<style>
    .product-image-thumbnails {
        display: flex;
        gap: 5px;
        flex-wrap: wrap;
    }
    .product-image-thumbnails img {
        border-radius: 4px;
        cursor: pointer;
        transition: transform 0.3s;
    }
    .product-image-thumbnails img:hover {
        transform: scale(1.5);
        z-index: 10;
        position: relative;
    }
</style>