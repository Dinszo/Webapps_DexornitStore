<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Illuminate\Support\Collection;

class SalesReportExport implements WithMultipleSheets
{
    protected $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * @return array
     */
    public function sheets(): array
    {
        return [
            new SummarySheet($this->reportData),
            new ProductBreakdownSheet($this->reportData),
            new PaymentMethodBreakdownSheet($this->reportData),
        ];
    }
}

class SummarySheet implements FromCollection, WithHeadings, WithTitle
{
    protected $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return collect([
            [
                'start_date' => $this->reportData['start_date'],
                'end_date' => $this->reportData['end_date'],
                'total_orders' => $this->reportData['total_orders'],
                'total_revenue' => $this->reportData['total_revenue'],
                'average_order_value' => $this->reportData['average_order_value'],
            ]
        ]);
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Start Date',
            'End Date',
            'Total Orders',
            'Total Revenue',
            'Average Order Value',
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Summary';
    }
}

class ProductBreakdownSheet implements FromCollection, WithHeadings, WithTitle
{
    protected $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return collect($this->reportData['product_breakdown'])->map(function ($item) {
            return [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'units_sold' => $item['units_sold'],
                'revenue' => $item['revenue'],
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Product ID',
            'Product Name',
            'Units Sold',
            'Revenue',
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Product Breakdown';
    }
}

class PaymentMethodBreakdownSheet implements FromCollection, WithHeadings, WithTitle
{
    protected $reportData;

    public function __construct(array $reportData)
    {
        $this->reportData = $reportData;
    }

    /**
     * @return Collection
     */
    public function collection()
    {
        return collect($this->reportData['payment_method_breakdown'])->map(function ($item) {
            return [
                'payment_method' => $item['payment_method'],
                'total_orders' => $item['total_orders'],
                'total_revenue' => $item['total_revenue'],
            ];
        });
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Payment Method',
            'Total Orders',
            'Total Revenue',
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Payment Method Breakdown';
    }
}
