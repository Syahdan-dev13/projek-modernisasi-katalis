<?php

namespace App\Filament\Resources\TestingRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

use Filament\Tables\Actions\Action;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\BadgeColumn;
use App\Models\TestingRequest;

class TestingRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('document_no')
                    ->label('No. Registrasi')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer.name')
                    ->label('Pelanggan')
                    ->searchable(),
                TextColumn::make('type')
                    ->label('Jenis Uji'),
                TextColumn::make('sample_name')
                    ->label('Sampel'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Permohonan Baru' => 'warning',
                        'Menunggu Pembayaran' => 'info',
                        'Dalam Proses Pengujian' => 'primary',
                        'LHP Selesai' => 'success',
                        'Batal' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('total')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('test_date')
                    ->label('Tgl Uji')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Action::make('downloadLHP')
                    ->label('Cetak LHP')
                    ->icon('heroicon-o-document-arrow-down')
                    ->color('success')
                    ->action(function (TestingRequest $record) {
                        $pdf = Pdf::loadView('pdf.lhp', ['record' => $record]);
                        return response()->streamDownload(fn () => print($pdf->output()), "LHP-{$record->document_no}.pdf");
                    })
                    ->visible(fn (TestingRequest $record) => $record->status === 'LHP Selesai'),
                EditAction::make(),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
