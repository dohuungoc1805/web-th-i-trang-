<?php

namespace Database\Seeders;

use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');
        Storage::disk('public')->put('seed/px.png', $png);

        $roots = [
            ['Women', 'women', 1],
            ['Men', 'men', 2],
            ['Kids', 'kids', 3],
            ['Shoes & bags', 'shoes-bags', 4],
            ['Beauty', 'beauty', 5],
        ];
        $rootsBySlug = [];
        foreach ($roots as [$name, $slug, $pos]) {
            $rootsBySlug[$slug] = Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'parent_id' => null, 'position' => $pos, 'is_active' => true]
            );
        }

        $children = [
            'women' => [
                ['Dresses', 'women-dresses', 1],
                ['Tops & tees', 'women-tops', 2],
                ['Bottoms', 'women-bottoms', 3],
            ],
            'men' => [
                ['Shirts', 'men-shirts', 1],
                ['Pants & jeans', 'men-pants', 2],
                ['Jackets', 'men-jackets', 3],
            ],
            'kids' => [
                ['Boys', 'kids-boys', 1],
                ['Girls', 'kids-girls', 2],
            ],
        ];
        $cats = $rootsBySlug;
        foreach ($children as $parentSlug => $rows) {
            $parent = $rootsBySlug[$parentSlug];
            foreach ($rows as [$name, $slug, $pos]) {
                $cats[$slug] = Category::query()->updateOrCreate(
                    ['slug' => $slug],
                    ['name' => $name, 'parent_id' => $parent->id, 'position' => $pos, 'is_active' => true]
                );
            }
        }

        $items = [
            ['slug' => 'midi-dress', 'cat' => 'women-dresses', 'name' => 'Pleated midi dress', 'desc' => 'A-line cut, lined bodice, invisible side zipper. Ideal for office and evening wear.', 'price' => 899000, 'compare' => 1190000, 'sku' => 'DR-101', 'feat' => true, 'img' => 'https://picsum.photos/seed/midi-dress/600/750'],
            ['slug' => 'wrap-midi-dress', 'cat' => 'women-dresses', 'name' => 'Wrap satin midi dress', 'desc' => 'Adjustable waist tie, lightweight satin-feel fabric. Dry clean recommended.', 'price' => 759000, 'compare' => 990000, 'sku' => 'DR-204', 'feat' => true, 'img' => 'https://picsum.photos/seed/wrap-midi/600/750'],
            ['slug' => 'shirt-dress-linen', 'cat' => 'women-dresses', 'name' => 'Linen shirt dress', 'desc' => 'Breathable linen blend, chest pockets, belt included.', 'price' => 649000, 'compare' => null, 'sku' => 'DR-310', 'feat' => false, 'img' => 'https://picsum.photos/seed/shirt-dress/600/750'],
            ['slug' => 'knit-maxi-dress', 'cat' => 'women-dresses', 'name' => 'Ribbed knit maxi dress', 'desc' => 'Stretch rib knit, side slit, machine wash cold.', 'price' => 529000, 'compare' => 699000, 'sku' => 'DR-422', 'feat' => false, 'img' => 'https://picsum.photos/seed/knit-maxi/600/750'],

            ['slug' => 'cropped-cardigan', 'cat' => 'women-tops', 'name' => 'Cropped wool-blend cardigan', 'desc' => 'Soft wool blend, pearl buttons, cropped length.', 'price' => 459000, 'compare' => 599000, 'sku' => 'WT-011', 'feat' => true, 'img' => 'https://picsum.photos/seed/cardigan/600/750'],
            ['slug' => 'graphic-tee-cotton', 'cat' => 'women-tops', 'name' => 'Oversized cotton graphic tee', 'desc' => '240gsm cotton, dropped shoulders, vintage wash.', 'price' => 279000, 'compare' => null, 'sku' => 'WT-045', 'feat' => false, 'img' => 'https://picsum.photos/seed/graphic-tee/600/750'],
            ['slug' => 'silk-camisole', 'cat' => 'women-tops', 'name' => 'Silk-blend camisole', 'desc' => 'Adjustable straps, delicate lace trim at neckline.', 'price' => 349000, 'compare' => 449000, 'sku' => 'WT-088', 'feat' => false, 'img' => 'https://picsum.photos/seed/camisole/600/750'],

            ['slug' => 'high-rise-skinny-jeans', 'cat' => 'women-bottoms', 'name' => 'High-rise skinny jeans', 'desc' => 'Stretch denim, ankle length, five-pocket styling.', 'price' => 619000, 'compare' => 799000, 'sku' => 'WB-120', 'feat' => true, 'img' => 'https://picsum.photos/seed/skinny-jeans-w/600/750'],
            ['slug' => 'wide-leg-trousers', 'cat' => 'women-bottoms', 'name' => 'Pleated wide-leg trousers', 'desc' => 'Mid-weight woven fabric, pressed crease, hook closure.', 'price' => 589000, 'compare' => null, 'sku' => 'WB-205', 'feat' => false, 'img' => 'https://picsum.photos/seed/wide-trousers/600/750'],

            ['slug' => 'linen-shirt', 'cat' => 'men-shirts', 'name' => 'Linen casual shirt', 'desc' => 'Lightweight linen blend. Model height 180cm wears M. Machine wash cold.', 'price' => 599000, 'compare' => 799000, 'sku' => 'SH-001', 'feat' => true, 'img' => 'https://picsum.photos/seed/linen-shirt/600/750'],
            ['slug' => 'oxford-shirt-white', 'cat' => 'men-shirts', 'name' => 'Slim Oxford shirt', 'desc' => 'Crisp cotton Oxford cloth, button-down collar.', 'price' => 449000, 'compare' => null, 'sku' => 'SH-112', 'feat' => true, 'img' => 'https://picsum.photos/seed/oxford-shirt/600/750'],
            ['slug' => 'flannel-shirt-check', 'cat' => 'men-shirts', 'name' => 'Brushed flannel check shirt', 'desc' => 'Warm brushed cotton, chest pockets, relaxed fit.', 'price' => 499000, 'compare' => 649000, 'sku' => 'SH-240', 'feat' => false, 'img' => 'https://picsum.photos/seed/flannel-shirt/600/750'],
            ['slug' => 'polo-pique', 'cat' => 'men-shirts', 'name' => 'Performance piqué polo', 'desc' => 'Moisture-wicking piqué knit, ribbed collar and cuffs.', 'price' => 359000, 'compare' => null, 'sku' => 'SH-305', 'feat' => false, 'img' => 'https://picsum.photos/seed/polo-pique/600/750'],

            ['slug' => 'cargo-pants-tech', 'cat' => 'men-pants', 'name' => 'Technical cargo pants', 'desc' => 'Water-resistant shell, multiple pockets, articulated knees.', 'price' => 729000, 'compare' => 949000, 'sku' => 'MP-410', 'feat' => true, 'img' => 'https://picsum.photos/seed/cargo-pants/600/750'],
            ['slug' => 'selvedge-jeans', 'cat' => 'men-pants', 'name' => 'Straight selvedge jeans', 'desc' => 'Raw denim, straight leg, contrast stitching.', 'price' => 899000, 'compare' => null, 'sku' => 'MP-520', 'feat' => false, 'img' => 'https://picsum.photos/seed/selvedge-jeans/600/750'],

            ['slug' => 'wool-overcoat', 'cat' => 'men-jackets', 'name' => 'Single-breasted wool overcoat', 'desc' => 'Mid-weight wool blend, notch lapel, full lining.', 'price' => 1890000, 'compare' => 2490000, 'sku' => 'MJ-601', 'feat' => true, 'img' => 'https://picsum.photos/seed/wool-coat/600/750'],
            ['slug' => 'bomber-jacket-nylon', 'cat' => 'men-jackets', 'name' => 'Nylon bomber jacket', 'desc' => 'Lightweight fill, rib collar and cuffs, zip pockets.', 'price' => 1090000, 'compare' => null, 'sku' => 'MJ-702', 'feat' => false, 'img' => 'https://picsum.photos/seed/bomber/600/750'],

            ['slug' => 'kids-hoodie-fleece', 'cat' => 'kids-boys', 'name' => 'Kids fleece hoodie', 'desc' => 'Soft brushed fleece, kangaroo pocket, tag-free neck.', 'price' => 259000, 'compare' => 329000, 'sku' => 'KB-801', 'feat' => true, 'img' => 'https://picsum.photos/seed/kids-hoodie/600/750'],
            ['slug' => 'kids-chino-shorts', 'cat' => 'kids-boys', 'name' => 'Kids stretch chino shorts', 'desc' => 'Elastic waist with drawcord, durable cotton stretch.', 'price' => 199000, 'compare' => null, 'sku' => 'KB-815', 'feat' => false, 'img' => 'https://picsum.photos/seed/kids-shorts/600/750'],

            ['slug' => 'kids-tulle-skirt', 'cat' => 'kids-girls', 'name' => 'Kids tulle party skirt', 'desc' => 'Layered tulle, soft lining, elastic waistband.', 'price' => 229000, 'compare' => 299000, 'sku' => 'KG-901', 'feat' => true, 'img' => 'https://picsum.photos/seed/tulle-skirt/600/750'],
            ['slug' => 'kids-denim-jacket', 'cat' => 'kids-girls', 'name' => 'Kids denim jacket', 'desc' => 'Stretch denim, chest pockets, silver-tone buttons.', 'price' => 349000, 'compare' => null, 'sku' => 'KG-915', 'feat' => false, 'img' => 'https://picsum.photos/seed/kids-denim/600/750'],

            ['slug' => 'leather-loafers', 'cat' => 'shoes-bags', 'name' => 'Classic leather loafers', 'desc' => 'Genuine leather upper, cushioned insole, rubber outsole.', 'price' => 1290000, 'compare' => 1690000, 'sku' => 'SB-1001', 'feat' => true, 'img' => 'https://picsum.photos/seed/loafers/600/750'],
            ['slug' => 'canvas-sneakers-low', 'cat' => 'shoes-bags', 'name' => 'Low-top canvas sneakers', 'desc' => 'Vulcanised rubber sole, padded collar, everyday comfort.', 'price' => 599000, 'compare' => 799000, 'sku' => 'SB-1012', 'feat' => true, 'img' => 'https://picsum.photos/seed/canvas-sneakers/600/750'],
            ['slug' => 'leather-tote', 'cat' => 'shoes-bags', 'name' => 'Structured leather tote bag', 'desc' => 'Fits 13" laptop, interior zip pocket, shoulder straps.', 'price' => 1590000, 'compare' => null, 'sku' => 'SB-1103', 'feat' => false, 'img' => 'https://picsum.photos/seed/tote-bag/600/750'],
            ['slug' => 'nylon-backpack', 'cat' => 'shoes-bags', 'name' => 'Roll-top nylon backpack', 'desc' => 'Water-resistant shell, padded laptop sleeve, side bottle pockets.', 'price' => 890000, 'compare' => 1090000, 'sku' => 'SB-1120', 'feat' => false, 'img' => 'https://picsum.photos/seed/backpack/600/750'],

            ['slug' => 'vitamin-c-serum', 'cat' => 'beauty', 'name' => 'Vitamin C brightening serum', 'desc' => '15% vitamin C derivative, hyaluronic acid, AM use with SPF.', 'price' => 399000, 'compare' => 529000, 'sku' => 'BY-2001', 'feat' => true, 'img' => 'https://picsum.photos/seed/vitc-serum/600/750'],
            ['slug' => 'spf50-gel-cream', 'cat' => 'beauty', 'name' => 'SPF 50 gel-cream sunscreen', 'desc' => 'Broad spectrum UVA/UVB, non-greasy finish, 50ml.', 'price' => 279000, 'compare' => null, 'sku' => 'BY-2010', 'feat' => false, 'img' => 'https://picsum.photos/seed/spf-cream/600/750'],
        ];

        $variantSets = [
            'dress' => [
                ['size' => 'S', 'color' => 'Black', 'stock' => 12],
                ['size' => 'M', 'color' => 'Olive', 'stock' => 10],
                ['size' => 'L', 'color' => 'Navy', 'stock' => 8],
            ],
            'tops' => [
                ['size' => 'S', 'color' => 'Ivory', 'stock' => 15],
                ['size' => 'M', 'color' => 'Black', 'stock' => 20],
                ['size' => 'L', 'color' => 'Camel', 'stock' => 9],
            ],
            'bottoms' => [
                ['size' => '28', 'color' => 'Indigo', 'stock' => 14],
                ['size' => '30', 'color' => 'Indigo', 'stock' => 18],
                ['size' => '32', 'color' => 'Black', 'stock' => 11],
            ],
            'shirt' => [
                ['size' => 'S', 'color' => 'White', 'stock' => 16],
                ['size' => 'M', 'color' => 'White', 'stock' => 22],
                ['size' => 'L', 'color' => 'Navy', 'stock' => 17],
            ],
            'shoes' => [
                ['size' => '39', 'color' => 'Brown', 'stock' => 6],
                ['size' => '40', 'color' => 'Brown', 'stock' => 8],
                ['size' => '41', 'color' => 'Black', 'stock' => 7],
                ['size' => '42', 'color' => 'Black', 'stock' => 5],
            ],
            'bags' => [
                ['size' => 'One size', 'color' => 'Tan', 'stock' => 10],
                ['size' => 'One size', 'color' => 'Black', 'stock' => 12],
            ],
            'beauty' => [
                ['size' => '50ml', 'color' => 'Default', 'stock' => 40],
                ['size' => '50ml', 'color' => 'Bundle x2', 'stock' => 15],
            ],
            'kids' => [
                ['size' => '4Y', 'color' => 'Grey', 'stock' => 14],
                ['size' => '6Y', 'color' => 'Navy', 'stock' => 12],
                ['size' => '8Y', 'color' => 'Red', 'stock' => 10],
            ],
        ];

        foreach ($items as $row) {
            $cat = $cats[$row['cat']] ?? null;
            if (! $cat) {
                continue;
            }

            if ($row['cat'] === 'shoes-bags') {
                $variantKey = str_contains($row['slug'], 'tote') || str_contains($row['slug'], 'backpack')
                    ? 'bags'
                    : 'shoes';
            } else {
                $variantKey = match ($row['cat']) {
                    'women-dresses' => 'dress',
                    'women-tops' => 'tops',
                    'women-bottoms' => 'bottoms',
                    'men-shirts' => 'shirt',
                    'men-pants' => 'bottoms',
                    'men-jackets' => 'tops',
                    'kids-boys', 'kids-girls' => 'kids',
                    'beauty' => 'beauty',
                    default => 'tops',
                };
            }

            $product = Product::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'category_id' => $cat->id,
                    'name' => $row['name'],
                    'description' => $row['desc'],
                    'main_image' => $row['img'],
                    'price' => $row['price'],
                    'compare_price' => $row['compare'],
                    'sku' => $row['sku'],
                    'is_featured' => $row['feat'],
                    'is_active' => true,
                ]
            );

            ProductVariant::query()->where('product_id', $product->id)->delete();
            $set = $variantSets[$variantKey];
            foreach ($set as $i => $v) {
                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'stock' => $v['stock'],
                    'sku' => $row['sku'].'-'.($i + 1),
                ]);
            }
        }

        $bannerSlides = [
            ['title' => 'Mega fashion sale', 'path' => 'https://picsum.photos/seed/banner-mega/1400/420', 'link' => '/products', 'order' => 0],
            ['title' => 'New season footwear', 'path' => 'https://picsum.photos/seed/banner-shoes/1400/420', 'link' => '/products?q=shoes', 'order' => 1],
            ['title' => 'Beauty essentials', 'path' => 'https://picsum.photos/seed/banner-beauty/1400/420', 'link' => '/products?category='.$cats['beauty']->id, 'order' => 2],
            ['title' => 'Kids wear up to 40% off', 'path' => 'https://picsum.photos/seed/banner-kids/1400/420', 'link' => '/products?category='.$cats['kids']->id, 'order' => 3],
            ['title' => 'Members free shipping', 'path' => 'https://picsum.photos/seed/banner-ship/1400/420', 'link' => '/cart', 'order' => 4],
        ];

        foreach ($bannerSlides as $b) {
            Banner::query()->updateOrCreate(
                ['title' => $b['title']],
                [
                    'image_path' => $b['path'],
                    'link_url' => $b['link'],
                    'sort_order' => $b['order'],
                    'is_active' => true,
                ]
            );
        }

        $legacyPath = 'banners/hero-seed.png';
        Storage::disk('public')->put($legacyPath, $png);
        Banner::query()->where('title', 'New season')->delete();
    }
}
