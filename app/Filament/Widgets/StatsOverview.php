<?php

namespace App\Filament\Widgets;

use App\Models\Customer;
use App\Models\TestingRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Pelanggan', Customer::count())
                ->description('Pelanggan terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Total Permohonan', TestingRequest::count())
                ->description('Permohonan pengujian')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('info'),
            Stat::make('Total Pendapatan', 'Rp ' . number_format(TestingRequest::sum('total'), 0, ',', '.'))
                ->description('Akumulasi biaya pengujian')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('warning'),
        ];
    }
}
