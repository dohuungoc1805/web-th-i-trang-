<?php

namespace App\Imports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;

class ProductsImport implements ToCollection
{
    public int $created = 0;

    public int $updated = 0;

    public array $errors = [];

    public function collection(Collection $rows): void
    {
        $header = null;

        foreach ($rows as $index => $row) {
            $values = $row->map(fn ($value) => is_string($value) ? trim($value) : $value)->toArray();

            if ($index === 0) {
                $header = array_map(fn ($h) => Str::lower(trim((string) $h)), $values);
                continue;
            }

            if (! $header || count(array_filter($values, fn ($v) => $v !== null && $v !== '')) === 0) {
                continue;
            }

            $data = [];
            foreach ($header as $col => $key) {
                if ($key !== '') {
                    $data[$key] = $values[$col] ?? null;
                }
            }

            $sku = trim((string) ($data['sku'] ?? ''));
            $name = trim((string) ($data['name'] ?? ''));
            $categoryId = $data['category_id'] ?? null;
            $price = $data['price'] ?? null;

            if ($sku === '' || $name === '' || $categoryId === null || $price === null) {
                $this->errors[] = 'Dòng '.($index + 1).': thiếu sku/name/category_id/price';
                continue;
            }

            $payload = [
                'name' => $name,
                'slug' => Str::slug($name).'-'.Str::lower($sku),
                'category_id' => (int) $categoryId,
                'description' => (string) ($data['description'] ?? ''),
                'price' => (float) $price,
                'compare_price' => ($data['compare_price'] ?? null) !== null && $data['compare_price'] !== '' ? (float) $data['compare_price'] : null,
                'is_active' => ((string) ($data['is_active'] ?? '1')) !== '0',
            ];

            $product = Product::query()->where('sku', $sku)->first();
            if ($product) {
                $product->update($payload);
                $this->updated++;
            } else {
                Product::query()->create(array_merge($payload, ['sku' => $sku]));
                $this->created++;
            }
        }
    }
}
