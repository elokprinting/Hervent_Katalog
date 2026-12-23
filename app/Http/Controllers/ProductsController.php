<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductsController extends Controller
{
    public function index(Request $request, ?string $categoryPath = null): View|RedirectResponse
    {
        $queryCategory = $request->string('category')->trim()->toString();
        $queryGroup = $request->string('group')->trim()->toString();
        $queryCatalog = $request->string('catalog')->trim()->toString();

        // Redirect legacy query-filter URLs (?catalog=..., ?group=..., ?category=...) to clean /produk/{slug}
        if ($categoryPath === null) {
            $redirectSlug = '';
            if ($queryGroup !== '' && array_key_exists($queryGroup, Product::PRODUCT_GROUPS)) {
                $redirectSlug = $queryGroup;
            } elseif ($queryCatalog !== '' && array_key_exists($queryCatalog, Product::OCCASION_CATEGORIES)) {
                $redirectSlug = $queryCatalog;
            } elseif ($queryCategory !== '') {
                $redirectSlug = $queryCategory;
            }

            if ($redirectSlug !== '') {
                $preserved = array_filter([
                    'q' => $request->string('q')->trim()->toString(),
                    'sort' => $request->string('sort')->toString(),
                    'type' => $request->string('type')->toString(),
                    'page' => $request->query('page'),
                ], fn ($val) => $val !== null && $val !== '');

                return redirect()->route('products.category', array_merge(['category' => $redirectSlug], $preserved), 301);
            }
        }

        $category = '';
        $group = '';
        $catalogCategory = '';

        if ($categoryPath !== null && $categoryPath !== '') {
            if (array_key_exists($categoryPath, Product::PRODUCT_GROUPS)) {
                $group = $categoryPath;
            } elseif (array_key_exists($categoryPath, Product::OCCASION_CATEGORIES)) {
                $catalogCategory = $categoryPath;
            } else {
                $category = $categoryPath;
            }
        }

        $type = $request->string('type')->trim()->toString();
        $search = $request->string('q')->trim()->toString();
        $sort = $request->string('sort')->toString();

        $products = Product::query()
            ->select(['id', 'name', 'slug', 'category', 'catalog_category', 'product_type', 'description', 'price_min', 'price_max', 'minimum_order', 'image_url', 'is_featured'])
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($group, fn ($query) => $query->where(function ($query) use ($group) {
                $query->whereIn('category', Product::PRODUCT_GROUPS[$group]['categories'])
                    ->orWhere('category', $group);
            }))
            ->when(array_key_exists($catalogCategory, Product::OCCASION_CATEGORIES), fn ($query) => $query->where('catalog_category', $catalogCategory))
            ->when(in_array($type, ['package', 'single'], true), fn ($query) => $query->where('product_type', $type))
            ->when($search !== '', function ($query) use ($search) {
                $search = trim($search);
                $normalizedSearch = strtolower($search);

                $query->where(function ($query) use ($search, $normalizedSearch) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('catalog_category', 'like', "%{$search}%");

                    foreach (array_merge(Product::PRODUCT_CATEGORIES, Product::OCCASION_CATEGORIES) as $key => $label) {
                        $normalizedLabel = strtolower((string) $label);
                        $normalizedKey = strtolower((string) $key);

                        if (str_contains($normalizedLabel, $normalizedSearch) || str_contains($normalizedKey, $normalizedSearch)) {
                            $query->orWhere('category', $key)
                                ->orWhere('catalog_category', $key);
                        }
                    }
                });
            })
            ->when($sort === 'price_asc', fn ($query) => $query->orderBy('price_min'))
            ->when($sort === 'price_desc', fn ($query) => $query->orderByDesc('price_min'))
            ->when(! in_array($sort, ['price_asc', 'price_desc'], true), fn ($query) => $query->orderByDesc('is_featured')->orderBy('name'))
            ->paginate(18)
            ->withQueryString();

        $categories = Cache::remember('products.categories.v4', now()->addHour(), fn () => Product::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all());
        $categoryCounts = Product::query()
            ->selectRaw('category, count(*) as product_count')
            ->groupBy('category')
            ->pluck('product_count', 'category');

        $totalProductsCount = Cache::remember('products.total_count', now()->addHour(), fn () => Product::count());

        $activePathSlug = $categoryPath ?: '';
        $canonicalUrl = $activePathSlug !== ''
            ? route('products.category', $activePathSlug)
            : route('products.index');

        return view('products.index', [
            'products' => $products,
            'totalProductsCount' => $totalProductsCount,
            'categories' => $categories,
            'categoryCounts' => $categoryCounts,
            'activeCategory' => $category,
            'activeGroup' => $group,
            'productGroups' => Product::PRODUCT_GROUPS,
            'activeCatalogCategory' => $catalogCategory,
            'catalogCategories' => Product::OCCASION_CATEGORIES,
            'activeType' => $type,
            'search' => $search,
            'sort' => $sort,
            'activePathSlug' => $activePathSlug,
            'canonicalUrl' => $canonicalUrl,
        ]);
    }

    public function show(string $category, Product $product): View
    {
        $recommendedProducts = Product::where('id', '!=', $product->id)
            ->where('category', $product->category)
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(4)
            ->get(['id', 'name', 'slug', 'category', 'catalog_category', 'image_url']);

        $breadcrumbCategorySlug = $category !== '' ? $category : $product->canonical_category_slug;
        $breadcrumbCategoryLabel = Product::OCCASION_CATEGORIES[$breadcrumbCategorySlug]
            ?? Product::PRODUCT_GROUPS[$breadcrumbCategorySlug]['label']
            ?? Product::PRODUCT_CATEGORIES[$breadcrumbCategorySlug]
            ?? Str::headline($breadcrumbCategorySlug);

        return view('products.show', [
            'product' => $product,
            'recommendedProducts' => $recommendedProducts,
            'breadcrumbCategorySlug' => $breadcrumbCategorySlug,
            'breadcrumbCategoryLabel' => $breadcrumbCategoryLabel,
            'canonicalUrl' => route('products.show', [$product->canonical_category_slug, $product->slug]),
        ]);
    }

    /**
     * Redirect permanen 301 dari URL lama /products (beserta query filter) ke /produk.
     */
    public function legacyIndexRedirect(Request $request): RedirectResponse
    {
        $queryGroup = $request->string('group')->trim()->toString();
        $queryCatalog = $request->string('catalog')->trim()->toString();
        $queryCategory = $request->string('category')->trim()->toString();

        $preserved = array_filter([
            'q' => $request->string('q')->trim()->toString(),
            'sort' => $request->string('sort')->toString(),
            'type' => $request->string('type')->toString(),
            'page' => $request->query('page'),
        ], fn ($val) => $val !== null && $val !== '');

        $slug = '';
        if ($queryGroup !== '' && array_key_exists($queryGroup, Product::PRODUCT_GROUPS)) {
            $slug = $queryGroup;
        } elseif ($queryCatalog !== '' && array_key_exists($queryCatalog, Product::OCCASION_CATEGORIES)) {
            $slug = $queryCatalog;
        } elseif ($queryCategory !== '') {
            $slug = $queryCategory;
        }

        if ($slug !== '') {
            return redirect()->route('products.category', array_merge(['category' => $slug], $preserved), 301);
        }

        return redirect()->route('products.index', $preserved, 301);
    }

    /**
     * Redirect permanen 301 dari URL lama /product/{slug} ke /produk/{kategori}/{slug}.
     */
    public function legacyShowRedirect(Product $product): RedirectResponse
    {
        return redirect()->route('products.show', [$product->canonical_category_slug, $product->slug], 301);
    }
}
