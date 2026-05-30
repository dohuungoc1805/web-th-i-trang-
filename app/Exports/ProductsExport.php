<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ProductsExport implements FromCollection, WithHeadings
{
    public function headings(): array
    {
        return [
            'sku',
            'name',
            'category_id',
            'description',
            'price',
            'compare_price',
            'is_active',
        ];
    }

    public function collection()
    {
        return Product::query()
            ->select(['sku', 'name', 'category_id', 'description', 'price', 'compare_price', 'is_active'])
            ->orderBy('id')
            ->get();
    }
}
