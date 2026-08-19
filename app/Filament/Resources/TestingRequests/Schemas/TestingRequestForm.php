<?php

namespace App\Filament\Resources\TestingRequests\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;

class TestingRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Pelanggan & Sampel')
                    ->columns(2)
                    ->schema([
                        Select::make('customer_id')
                            ->relationship('customer', 'name')
                            ->required()
                            ->searchable()
                            ->preload(),
                        TextInput::make('document_no')
                            ->disabled()
                            ->placeholder('Otomatis'),
                        TextInput::make('type')
                            ->required(),
                        TextInput::make('sample_name')
                            ->required(),
                        TextInput::make('size')
                            ->required()
                            ->numeric()
                            ->default(0),
                        TextInput::make('unit')
                            ->required()
                            ->default('g'),
                    ]),
                
                Section::make('Status & Pembayaran')
                    ->columns(2)
                    ->schema([
                        Select::make('status')
                            ->options([
                                'Permohonan Baru' => 'Permohonan Baru',
                                'Menunggu Pembayaran' => 'Menunggu Pembayaran',
                                'Dalam Proses Pengujian' => 'Dalam Proses Pengujian',
                                'LHP Selesai' => 'LHP Selesai',
                                'Batal' => 'Batal',
                            ])
                            ->required()
                            ->default('Permohonan Baru'),
                        TextInput::make('total')
                            ->required()
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0),
                        DateTimePicker::make('paid_at'),
                        DatePicker::make('estimation_dt'),
                        Textarea::make('notes')
                            ->columnSpanFull(),
                    ]),

                Section::make('Hasil Pengujian (Untuk LHP)')
                    ->description('Bagian ini diisi setelah pengujian selesai untuk dicetak ke PDF.')
                    ->columns(2)
                    ->schema([
                        DatePicker::make('test_date')
                            ->label('Tanggal Pengujian'),
                        TextInput::make('lab_head_name')
                            ->label('Nama Penandatangan')
                            ->default('Kepala Laboratorium'),
                        Textarea::make('result_description')
                            ->label('Deskripsi Hasil Pengujian')
                            ->placeholder('Masukkan rincian hasil analisis di sini...')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
