<?php

use App\Models\Admin\Test_Series\TestCategory;
use App\Models\Admin\Test_Series\TestSubcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
if (! function_exists('category_type_normalize')) {
    function category_type_normalize(?string $type): string
    {
        $type = strtolower(trim((string) $type));

        return in_array($type, ['courses', 'course'], true)
            ? TestCategory::TYPE_COURSES
            : TestCategory::TYPE_TEST_SERIES;
    }
}

if (! function_exists('category_type_label')) {
    function category_type_label(?string $type): string
    {
        return TestCategory::typeOptions()[category_type_normalize($type)] ?? 'Test Series';
    }
}

if (! function_exists('categories_for_type')) {
    /**
     * Get categories for test series or courses module.
     */
    function categories_for_type(?string $type = null, bool $activeOnly = true): Collection
    {
        $query = TestCategory::query()->ofType(category_type_normalize($type));

        if ($activeOnly) {
            $query->active();
        }

        return $query->orderBy('name')->get();
    }
}

if (! function_exists('subcategories_for_type')) {
    /**
     * Flat list of subcategories whose parent category matches the module type.
     */
    function subcategories_for_type(?string $type = null, bool $activeOnly = true): Collection
    {
        $query = TestSubcategory::query()
            ->whereHas('category', fn ($q) => $q->ofType(category_type_normalize($type)));

        if ($activeOnly) {
            $query->active();
        }

        return $query->with('category')->orderBy('name')->get();
    }
}

if (! function_exists('subcategories_for_category')) {
    /**
     * Get subcategories for a single category id.
     */
    function subcategories_for_category(int|string|null $categoryId, bool $activeOnly = true): Collection
    {
        if (empty($categoryId)) {
            return collect();
        }

        $query = TestSubcategory::query()->where('category_id', $categoryId);

        if ($activeOnly) {
            $query->active();
        }

        return $query->orderBy('name')->get();
    }
}

if (! function_exists('subcategories_by_category_type')) {
    /**
     * Subcategories grouped by parent category for a module type.
     *
     * @return array<int, Collection>
     */
    function subcategories_by_category_type(?string $type = null, bool $activeOnly = true): array
    {
        $categories = categories_for_type($type, $activeOnly);
        $grouped = [];

        foreach ($categories as $category) {
            $grouped[$category->id] = subcategories_for_category($category->id, $activeOnly);
        }

        return $grouped;
    }
}

if (! function_exists('category_subcategory_select_options')) {
    /**
     * Build <option> HTML for category → subcategory dependent dropdowns.
     */
    function category_subcategory_select_options(
        ?string $type = null,
        ?int $selectedCategoryId = null,
        ?int $selectedSubcategoryId = null,
        bool $activeOnly = true
    ): string {
        $categories = categories_for_type($type, $activeOnly);
        $html = '<option value="">Select Subcategory</option>';

        foreach ($categories as $category) {
            $subs = subcategories_for_category($category->id, $activeOnly);
            if ($subs->isEmpty()) {
                continue;
            }

            $html .= '<optgroup label="' . e($category->name) . '">';
            foreach ($subs as $sub) {
                $selected = (int) $selectedSubcategoryId === (int) $sub->id ? ' selected' : '';
                $html .= '<option value="' . $sub->id . '" data-category-id="' . $category->id . '"' . $selected . '>'
                    . e($sub->name) . '</option>';
            }
            $html .= '</optgroup>';
        }

        return $html;
    }
}

if (! function_exists('category_select_options')) {
    function category_select_options(
        ?string $type = null,
        ?int $selectedId = null,
        bool $activeOnly = true,
        string $placeholder = 'Select Category'
    ): string {
        $html = '<option value="">' . e($placeholder) . '</option>';

        foreach (categories_for_type($type, $activeOnly) as $category) {
            $selected = (int) $selectedId === (int) $category->id ? ' selected' : '';
            $html .= '<option value="' . $category->id . '"' . $selected . '>' . e($category->name) . '</option>';
        }

        return $html;
    }
}

if (! function_exists('resolve_category_type_from_request')) {
    function resolve_category_type_from_request(Request $request): string
    {
        if ($request->filled('type')) {
            return category_type_normalize($request->get('type'));
        }

        if ($request->filled('category_type')) {
            return category_type_normalize($request->get('category_type'));
        }

        $routeName = $request->route()?->getName() ?? '';

        $coursePatterns = [
            'admin.courses.categories.',
            'admin.courses.subcategories.',
            'admin.course-categories.',
            'teacher.courses.categories.',
            'teacher.courses.subcategories.',
        ];

        foreach ($coursePatterns as $pattern) {
            if (str_starts_with($routeName, $pattern)) {
                return TestCategory::TYPE_COURSES;
            }
        }

        return TestCategory::TYPE_TEST_SERIES;
    }
}

if (! function_exists('category_routes_for_type')) {
    /**
     * Named routes for category CRUD screens by module type.
     */
    function category_routes_for_type(string $type, string $panel = 'admin'): array
    {
        $type = category_type_normalize($type);
        $isCourses = $type === TestCategory::TYPE_COURSES;

        if ($panel === 'teacher') {
            return [
                'routePrefix' => $isCourses ? 'teacher.courses.categories' : 'teacher.test-categories',
                'subRoutePrefix' => $isCourses ? 'teacher.courses.subcategories' : 'teacher.test-subcategories',
            ];
        }

        return [
            'routePrefix' => $isCourses ? 'admin.courses.categories' : 'admin.test-categories',
            'subRoutePrefix' => $isCourses ? 'admin.courses.subcategories' : 'admin.test-subcategories',
        ];
    }
}
