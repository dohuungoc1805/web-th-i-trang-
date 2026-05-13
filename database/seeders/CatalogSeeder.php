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
            ['Nữ', 'women', 1],
            ['Nam', 'men', 2],
            ['Trẻ em', 'kids', 3],
            ['Giày & túi', 'shoes-bags', 4],
            ['Làm đẹp', 'beauty', 5],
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
                ['Váy đầm', 'women-dresses', 1],
                ['Áo & thun', 'women-tops', 2],
                ['Quần', 'women-bottoms', 3],
            ],
            'men' => [
                ['Áo sơ mi', 'men-shirts', 1],
                ['Quần & jean', 'men-pants', 2],
                ['Áo khoác', 'men-jackets', 3],
            ],
            'kids' => [
                ['Bé trai', 'kids-boys', 1],
                ['Bé gái', 'kids-girls', 2],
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
            ['slug' => 'midi-dress', 'cat' => 'women-dresses', 'name' => 'Váy midi xếp ly', 'desc' => 'Dáng chữ A, thân có lót, khóa ẩn bên hông. Phù hợp công sở và dạo phố.', 'price' => 899000, 'compare' => 1190000, 'sku' => 'DR-101', 'feat' => true, 'img' => 'https://picsum.photos/seed/midi-dress/600/750'],
            ['slug' => 'wrap-midi-dress', 'cat' => 'women-dresses', 'name' => 'Váy midi satin cổ chữ V', 'desc' => 'Thắt eo điều chỉnh được, vải satin nhẹ. Nên giặt khô.', 'price' => 759000, 'compare' => 990000, 'sku' => 'DR-204', 'feat' => true, 'img' => 'https://picsum.photos/seed/wrap-midi/600/750'],
            ['slug' => 'shirt-dress-linen', 'cat' => 'women-dresses', 'name' => 'Váy sơ mi linen', 'desc' => 'Pha linen thoáng, có túi ngực, kèm thắt lưng.', 'price' => 649000, 'compare' => null, 'sku' => 'DR-310', 'feat' => false, 'img' => 'https://picsum.photos/seed/shirt-dress/600/750'],
            ['slug' => 'knit-maxi-dress', 'cat' => 'women-dresses', 'name' => 'Váy maxi len gân', 'desc' => 'Len co giãn, xẻ tà nhẹ, giặt máy chế độ lạnh.', 'price' => 529000, 'compare' => 699000, 'sku' => 'DR-422', 'feat' => false, 'img' => 'https://picsum.photos/seed/knit-maxi/600/750'],

            ['slug' => 'cropped-cardigan', 'cat' => 'women-tops', 'name' => 'Áo len cardigan ngắn', 'desc' => 'Pha len mềm, nút ngọc trai, dáng crop.', 'price' => 459000, 'compare' => 599000, 'sku' => 'WT-011', 'feat' => true, 'img' => 'https://picsum.photos/seed/cardigan/600/750'],
            ['slug' => 'graphic-tee-cotton', 'cat' => 'women-tops', 'name' => 'Áo thun cotton in họa tiết', 'desc' => 'Cotton 240gsm, vai rộng, wash vintage.', 'price' => 279000, 'compare' => null, 'sku' => 'WT-045', 'feat' => false, 'img' => 'https://picsum.photos/seed/graphic-tee/600/750'],
            ['slug' => 'silk-camisole', 'cat' => 'women-tops', 'name' => 'Áo hai dây pha lụa', 'desc' => 'Dây điều chỉnh, viền ren cổ tinh tế.', 'price' => 349000, 'compare' => 449000, 'sku' => 'WT-088', 'feat' => false, 'img' => 'https://picsum.photos/seed/camisole/600/750'],

            ['slug' => 'high-rise-skinny-jeans', 'cat' => 'women-bottoms', 'name' => 'Quần jean skinny cạp cao', 'desc' => 'Denim co giãn, dài tới mắt cá, túi năm.', 'price' => 619000, 'compare' => 799000, 'sku' => 'WB-120', 'feat' => true, 'img' => 'https://picsum.photos/seed/skinny-jeans-w/600/750'],
            ['slug' => 'wide-leg-trousers', 'cat' => 'women-bottoms', 'name' => 'Quần ống rộng ly xếp', 'desc' => 'Vải dệt vừa, ly giữa, cúc cài.', 'price' => 589000, 'compare' => null, 'sku' => 'WB-205', 'feat' => false, 'img' => 'https://picsum.photos/seed/wide-trousers/600/750'],

            ['slug' => 'linen-shirt', 'cat' => 'men-shirts', 'name' => 'Áo sơ mi linen thường ngày', 'desc' => 'Pha linen nhẹ. Mẫu cao 180cm mặc M. Giặt máy nước lạnh.', 'price' => 599000, 'compare' => 799000, 'sku' => 'SH-001', 'feat' => true, 'img' => 'https://picsum.photos/seed/linen-shirt/600/750'],
            ['slug' => 'oxford-shirt-white', 'cat' => 'men-shirts', 'name' => 'Áo sơ mi Oxford slim', 'desc' => 'Vải Oxford cotton cứng, cổ bẻ cài nút.', 'price' => 449000, 'compare' => null, 'sku' => 'SH-112', 'feat' => true, 'img' => 'https://picsum.photos/seed/oxford-shirt/600/750'],
            ['slug' => 'flannel-shirt-check', 'cat' => 'men-shirts', 'name' => 'Áo flannel kẻ caro', 'desc' => 'Cotton brushed ấm, túi ngực, dáng thoải mái.', 'price' => 499000, 'compare' => 649000, 'sku' => 'SH-240', 'feat' => false, 'img' => 'https://picsum.photos/seed/flannel-shirt/600/750'],
            ['slug' => 'polo-pique', 'cat' => 'men-shirts', 'name' => 'Áo polo piqué thể thao', 'desc' => 'Dệt piqué thấm mồ hôi, cổ và tay bo gân.', 'price' => 359000, 'compare' => null, 'sku' => 'SH-305', 'feat' => false, 'img' => 'https://picsum.photos/seed/polo-pique/600/750'],

            ['slug' => 'cargo-pants-tech', 'cat' => 'men-pants', 'name' => 'Quần cargo kỹ thuật', 'desc' => 'Vỏ chống nước nhẹ, nhiều túi, khớp gối dễ cử động.', 'price' => 729000, 'compare' => 949000, 'sku' => 'MP-410', 'feat' => true, 'img' => 'https://picsum.photos/seed/cargo-pants/600/750'],
            ['slug' => 'selvedge-jeans', 'cat' => 'men-pants', 'name' => 'Quần jean selvedge ống thẳng', 'desc' => 'Denim raw, ống thẳng, chỉ contrast.', 'price' => 899000, 'compare' => null, 'sku' => 'MP-520', 'feat' => false, 'img' => 'https://picsum.photos/seed/selvedge-jeans/600/750'],

            ['slug' => 'wool-overcoat', 'cat' => 'men-jackets', 'name' => 'Áo khoác len một hàng nút', 'desc' => 'Pha len vừa, ve cổ chữ V, lót đầy đủ.', 'price' => 1890000, 'compare' => 2490000, 'sku' => 'MJ-601', 'feat' => true, 'img' => 'https://picsum.photos/seed/wool-coat/600/750'],
            ['slug' => 'bomber-jacket-nylon', 'cat' => 'men-jackets', 'name' => 'Áo khoác bomber nylon', 'desc' => 'Đệm nhẹ, bo cổ tay gân, túi khóa kéo.', 'price' => 1090000, 'compare' => null, 'sku' => 'MJ-702', 'feat' => false, 'img' => 'https://picsum.photos/seed/bomber/600/750'],

            ['slug' => 'kids-hoodie-fleece', 'cat' => 'kids-boys', 'name' => 'Áo hoodie nỉ bé trai', 'desc' => 'Ni chải mềm, túi kangaroo, cổ không mác gây ngứa.', 'price' => 259000, 'compare' => 329000, 'sku' => 'KB-801', 'feat' => true, 'img' => 'https://picsum.photos/seed/kids-hoodie/600/750'],
            ['slug' => 'kids-chino-shorts', 'cat' => 'kids-boys', 'name' => 'Quần short kaki co giãn bé trai', 'desc' => 'Lưng chun dây rút, cotton stretch bền.', 'price' => 199000, 'compare' => null, 'sku' => 'KB-815', 'feat' => false, 'img' => 'https://picsum.photos/seed/kids-shorts/600/750'],

            ['slug' => 'kids-tulle-skirt', 'cat' => 'kids-girls', 'name' => 'Chân váy tuần tiệc bé gái', 'desc' => 'Nhiều lớp tuần, lót mềm, lưng chun.', 'price' => 229000, 'compare' => 299000, 'sku' => 'KG-901', 'feat' => true, 'img' => 'https://picsum.photos/seed/tulle-skirt/600/750'],
            ['slug' => 'kids-denim-jacket', 'cat' => 'kids-girls', 'name' => 'Áo khoác denim bé gái', 'desc' => 'Denim co giãn, túi ngực, nút bạc.', 'price' => 349000, 'compare' => null, 'sku' => 'KG-915', 'feat' => false, 'img' => 'https://picsum.photos/seed/kids-denim/600/750'],

            ['slug' => 'leather-loafers', 'cat' => 'shoes-bags', 'name' => 'Giày loafer da cổ điển', 'desc' => 'Da thật, đệm êm, đế cao su.', 'price' => 1290000, 'compare' => 1690000, 'sku' => 'SB-1001', 'feat' => true, 'img' => 'https://picsum.photos/seed/loafers/600/750'],
            ['slug' => 'canvas-sneakers-low', 'cat' => 'shoes-bags', 'name' => 'Giày sneaker canvas cổ thấp', 'desc' => 'Đế lưu hóa, cổ đệm, đi hằng ngày thoải mái.', 'price' => 599000, 'compare' => 799000, 'sku' => 'SB-1012', 'feat' => true, 'img' => 'https://picsum.photos/seed/canvas-sneakers/600/750'],
            ['slug' => 'leather-tote', 'cat' => 'shoes-bags', 'name' => 'Túi tote da đứng form', 'desc' => 'Chứa laptop 13", ngăn khóa trong, quai đeo vai.', 'price' => 1590000, 'compare' => null, 'sku' => 'SB-1103', 'feat' => false, 'img' => 'https://picsum.photos/seed/tote-bag/600/750'],
            ['slug' => 'nylon-backpack', 'cat' => 'shoes-bags', 'name' => 'Balo nylon miệng gập', 'desc' => 'Vỏ chống nước, ngăn laptop đệm, túi bình nước hai bên.', 'price' => 890000, 'compare' => 1090000, 'sku' => 'SB-1120', 'feat' => false, 'img' => 'https://picsum.photos/seed/backpack/600/750'],

            ['slug' => 'vitamin-c-serum', 'cat' => 'beauty', 'name' => 'Serum vitamin C sáng da', 'desc' => '15% dẫn xuất vitamin C, HA, dùng sáng kèm kem chống nắng.', 'price' => 399000, 'compare' => 529000, 'sku' => 'BY-2001', 'feat' => true, 'img' => 'https://picsum.photos/seed/vitc-serum/600/750'],
            ['slug' => 'spf50-gel-cream', 'cat' => 'beauty', 'name' => 'Kem chống nắng gel SPF 50', 'desc' => 'Quang phổ UVA/UVB, finish không nhờn, 50ml.', 'price' => 279000, 'compare' => null, 'sku' => 'BY-2010', 'feat' => false, 'img' => 'https://picsum.photos/seed/spf-cream/600/750'],
        ];

        foreach ($items as &$item) {
            if (in_array($item['slug'], ['midi-dress', 'shirt-dress-linen', 'kids-hoodie-fleece', 'vitamin-c-serum'], true)) {
                $item['new'] = true;
            }
        }
        unset($item);

        $variantSets = [
            'dress' => [
                ['size' => 'S', 'color' => 'Đen', 'stock' => 12],
                ['size' => 'M', 'color' => 'Ô liu', 'stock' => 10],
                ['size' => 'L', 'color' => 'Navy', 'stock' => 8],
            ],
            'tops' => [
                ['size' => 'S', 'color' => 'Ngà', 'stock' => 15],
                ['size' => 'M', 'color' => 'Đen', 'stock' => 20],
                ['size' => 'L', 'color' => 'Camel', 'stock' => 9],
            ],
            'bottoms' => [
                ['size' => '28', 'color' => 'Indigo', 'stock' => 14],
                ['size' => '30', 'color' => 'Indigo', 'stock' => 18],
                ['size' => '32', 'color' => 'Đen', 'stock' => 11],
            ],
            'shirt' => [
                ['size' => 'S', 'color' => 'Trắng', 'stock' => 16],
                ['size' => 'M', 'color' => 'Trắng', 'stock' => 22],
                ['size' => 'L', 'color' => 'Navy', 'stock' => 17],
            ],
            'shoes' => [
                ['size' => '39', 'color' => 'Nâu', 'stock' => 6],
                ['size' => '40', 'color' => 'Nâu', 'stock' => 8],
                ['size' => '41', 'color' => 'Đen', 'stock' => 7],
                ['size' => '42', 'color' => 'Đen', 'stock' => 5],
            ],
            'bags' => [
                ['size' => 'Freesize', 'color' => 'Tan', 'stock' => 10],
                ['size' => 'Freesize', 'color' => 'Đen', 'stock' => 12],
            ],
            'beauty' => [
                ['size' => '50ml', 'color' => 'Mặc định', 'stock' => 40],
                ['size' => '50ml', 'color' => 'Combo x2', 'stock' => 15],
            ],
            'kids' => [
                ['size' => '4Y', 'color' => 'Xám', 'stock' => 14],
                ['size' => '6Y', 'color' => 'Navy', 'stock' => 12],
                ['size' => '8Y', 'color' => 'Đỏ', 'stock' => 10],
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

            $isOnSaleSeed = isset($row['compare']) && $row['compare'] !== null && (float) $row['compare'] > (float) $row['price'];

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
                    'is_hot' => (bool) ($row['hot'] ?? $row['feat']),
                    'is_on_sale' => (bool) ($row['sale'] ?? $isOnSaleSeed),
                    'is_new' => (bool) ($row['new'] ?? false),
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
            ['title' => 'Siêu sale thời trang', 'path' => 'https://picsum.photos/seed/banner-mega/1400/420', 'link' => '/products', 'order' => 0],
            ['title' => 'Giày dép mùa mới', 'path' => 'https://picsum.photos/seed/banner-shoes/1400/420', 'link' => '/products?q=giày', 'order' => 1],
            ['title' => 'Mỹ phẩm chăm da', 'path' => 'https://picsum.photos/seed/banner-beauty/1400/420', 'link' => '/products?category='.$cats['beauty']->id, 'order' => 2],
            ['title' => 'Đồ trẻ em giảm tới 40%', 'path' => 'https://picsum.photos/seed/banner-kids/1400/420', 'link' => '/products?category='.$cats['kids']->id, 'order' => 3],
            ['title' => 'Thành viên miễn phí ship', 'path' => 'https://picsum.photos/seed/banner-ship/1400/420', 'link' => '/cart', 'order' => 4],
        ];

        foreach ($bannerSlides as $b) {
            Banner::query()->updateOrCreate(
                ['sort_order' => $b['order']],
                [
                    'title' => $b['title'],
                    'image_path' => $b['path'],
                    'link_url' => $b['link'],
                    'is_active' => true,
                ]
            );
        }

        $legacyPath = 'banners/hero-seed.png';
        Storage::disk('public')->put($legacyPath, $png);
    }
}
