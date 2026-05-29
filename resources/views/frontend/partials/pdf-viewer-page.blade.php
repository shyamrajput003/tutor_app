<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle ?? 'PDF Preview' }} | TutorWale</title>
    <link rel="icon" href="{{ asset('assets/frontend/images/favicons/favicon.ico') }}">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #eef1f6;
            color: #333;
            min-height: 100vh;
        }

        .preview-topbar {
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .preview-topbar-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .preview-brand {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
            color: inherit;
        }

        .preview-brand img {
            width: 145px;
            height: 45px;
            object-fit: contain;
        }

        .preview-meta {
            flex: 1;
            min-width: 180px;
        }

        .preview-meta h1 {
            font-size: 1rem;
            font-weight: 600;
            line-height: 1.35;
            margin-bottom: 2px;
        }

        .preview-meta p {
            font-size: 0.82rem;
            color: #6b7280;
        }

        .preview-back {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: #667eea;
            color: #fff;
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .preview-back:hover {
            background: #5a6fd6;
            color: #fff;
        }

        .preview-main {
            max-width: 960px;
            margin: 0 auto;
            padding: 24px 16px 48px;
        }

        .pdf-status {
            text-align: center;
            padding: 40px 16px;
            color: #6b7280;
            font-size: 0.95rem;
        }

        .pdf-status.error {
            color: #dc2626;
        }

        .pdf-pages {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 20px;
        }

        .pdf-page-wrap {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 100%;
            max-width: 100%;
        }

        .pdf-page-label {
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
            padding: 8px 14px;
            font-size: 0.8rem;
            color: #64748b;
            font-weight: 600;
        }

        .pdf-page-wrap canvas {
            display: block;
            width: 100% !important;
            height: auto !important;
        }

        @media (max-width: 575px) {
            .preview-brand img {
                width: 110px;
                height: 36px;
            }

            .preview-meta h1 {
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <header class="preview-topbar">
        <div class="preview-topbar-inner">
            <a href="{{ url('/') }}" class="preview-brand">
                <img src="{{ asset('assets/frontend/images/resources/logo-1.jpeg') }}" alt="TutorWale">
            </a>
            <div class="preview-meta">
                <h1>{{ $heading }}</h1>
                @if(!empty($subheading))
                    <p>{{ $subheading }}</p>
                @endif
            </div>
            <a href="{{ $backUrl }}" class="preview-back">← {{ $backLabel ?? 'Back' }}</a>
        </div>
    </header>

    <main class="preview-main">
        <div id="pdfStatus" class="pdf-status">Loading PDF pages…</div>
        <div id="pdfPages" class="pdf-pages"></div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
    <script>
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';

        const pdfUrl = @json($pdfStreamUrl);
        const statusEl = document.getElementById('pdfStatus');
        const pagesEl = document.getElementById('pdfPages');

        async function renderPdf() {
            try {
                const pdf = await pdfjsLib.getDocument(pdfUrl).promise;
                statusEl.textContent = 'Rendering ' + pdf.numPages + ' page(s)…';

                for (let pageNum = 1; pageNum <= pdf.numPages; pageNum++) {
                    const page = await pdf.getPage(pageNum);
                    const viewport = page.getViewport({ scale: 1.5 });

                    const wrap = document.createElement('div');
                    wrap.className = 'pdf-page-wrap';

                    const label = document.createElement('div');
                    label.className = 'pdf-page-label';
                    label.textContent = 'Page ' + pageNum + ' of ' + pdf.numPages;
                    wrap.appendChild(label);

                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.width = viewport.width;
                    canvas.height = viewport.height;
                    wrap.appendChild(canvas);

                    pagesEl.appendChild(wrap);

                    await page.render({ canvasContext: context, viewport: viewport }).promise;
                }

                statusEl.style.display = 'none';
            } catch (error) {
                statusEl.textContent = 'Unable to load PDF preview. Please try again or download the file.';
                statusEl.classList.add('error');
                console.error(error);
            }
        }

        renderPdf();
    </script>
</body>
</html>
