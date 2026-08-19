<?php

namespace App\Filament\Widgets;

use App\Models\TestingRequest;
use Filament\Widgets\ChartWidget;

class StatusChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Status Permohonan';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = TestingRequest::select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Status',
                    'data' => $data->pluck('count')->toArray(),
                    'backgroundColor' => [
                        '#fbbf24', // Warning (Baru)
                        '#60a5fa', // Info (Bayar)
                        '#34d399', // Success (Selesai)
                        '#f87171', // Danger (Batal)
                    ],
                ],
            ],
            'labels' => $data->pluck('status')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
