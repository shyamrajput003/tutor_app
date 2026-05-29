<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsPage;
use App\Models\FaqItem;
use Illuminate\Http\Request;

class FooterPageController extends Controller
{
    public function index()
    {
        $pages = CmsPage::query()
            ->whereIn('slug', array_keys(CmsPage::SLUGS))
            ->orderByRaw("FIELD(slug, 'privacy-policy', 'terms-conditions', 'refund-policy', 'faq')")
            ->get()
            ->keyBy('slug');

        return view('admin.footer-pages.index', compact('pages'));
    }

    public function edit(string $slug)
    {
        if ($slug === 'faq') {
            return $this->editFaq();
        }

        if (! array_key_exists($slug, CmsPage::SLUGS)) {
            abort(404);
        }

        $page = CmsPage::where('slug', $slug)->firstOrFail();

        return view('admin.footer-pages.edit', compact('page', 'slug'));
    }

    public function update(Request $request, string $slug)
    {
        if ($slug === 'faq') {
            return $this->updateFaqIntro($request);
        }

        if (! array_key_exists($slug, CmsPage::SLUGS)) {
            abort(404);
        }

        $page = CmsPage::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $page->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.footer-pages.edit', $slug)
            ->with('success', CmsPage::SLUGS[$slug] . ' updated successfully.');
    }

    protected function editFaq()
    {
        $page = CmsPage::where('slug', 'faq')->firstOrFail();
        $faqItems = FaqItem::ordered()->get();

        return view('admin.footer-pages.faq', compact('page', 'faqItems'));
    }

    protected function updateFaqIntro(Request $request)
    {
        $page = CmsPage::where('slug', 'faq')->firstOrFail();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);

        $page->update([
            'title' => $validated['title'],
            'content' => $validated['content'] ?? '',
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.footer-pages.edit', 'faq')
            ->with('success', 'FAQ page intro updated successfully.');
    }

    public function storeFaqItem(Request $request)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        FaqItem::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'] ?? '',
            'sort_order' => $validated['sort_order'] ?? ((int) FaqItem::max('sort_order') + 1),
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.footer-pages.edit', 'faq')
            ->with('success', 'FAQ item added.');
    }

    public function updateFaqItem(Request $request, FaqItem $faqItem)
    {
        $validated = $request->validate([
            'question' => 'required|string|max:500',
            'answer' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $faqItem->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'] ?? '',
            'sort_order' => $validated['sort_order'] ?? $faqItem->sort_order,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.footer-pages.edit', 'faq')
            ->with('success', 'FAQ item updated.');
    }

    public function destroyFaqItem(FaqItem $faqItem)
    {
        $faqItem->delete();

        return redirect()
            ->route('admin.footer-pages.edit', 'faq')
            ->with('success', 'FAQ item removed.');
    }
}
