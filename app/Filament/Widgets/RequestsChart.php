<?php

namespace App\Filament\Widgets;

use App\Models\TestingRequest;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class RequestsChart extends ChartWidget
{
    protected ?string $heading = 'Pertumbuhan Permohonan (Bulanan)';
    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = TestingRequest::select(
            DB::raw('count(*) as count'),
            DB::raw('MONTH(created_at) as month')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $counts = array_fill(0, 12, 0);
        foreach ($data as $item) {
            $counts[intval($item->month) - 1] = $item->count;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Permohonan',
                    'data' => $counts,
                    'fill' => 'start',
                    'borderColor' => '#10b981',
                    'backgroundColor' => '#ecfdf5',
                ],
            ],
            'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
