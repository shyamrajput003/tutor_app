@include('frontend.partials.pdf-viewer-page', [
    'pageTitle' => $product->title . ' — PDF Preview',
    'heading' => $product->title,
    'subheading' => $fileName,
    'backUrl' => $backUrl,
    'backLabel' => 'Back to Product',
    'pdfStreamUrl' => $pdfStreamUrl,
])
