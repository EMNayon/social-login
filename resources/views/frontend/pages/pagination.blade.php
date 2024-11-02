
@php
    // Modify the grouping to maintain pagination
    $page = request()->get('page', 1);
    $currentCategory = request()->get('category', null);

    if ($currentCategory) {
        // Filter products for current category only
        $category_products = $products->filter(function($product) use ($currentCategory) {
            $category = DB::table('categories')
                ->where('id', $product->child_cat_id)
                ->first();
            return $category && $category->title === $currentCategory;
        });

        // Paginate the filtered products
        $paginated_products = new \Illuminate\Pagination\LengthAwarePaginator(
            $category_products->forPage($page, 12), // 12 items per page
            $category_products->count(),
            12,
            $page,
            ['path' => request()->url(), 'query' => ['category' => $currentCategory]]
        );

        $grouped_products = [$currentCategory => $paginated_products];
    } else {
        // Group all products by category
        $grouped_products = $products->groupBy(function ($product) {
            $category = DB::table('categories')
                ->where('id', $product->child_cat_id)
                ->first();
            return $category ? $category->title : 'No Category';
        });
    }
@endphp
{{-- Display category tabs --}}

