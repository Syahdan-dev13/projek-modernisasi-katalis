<?php

// Menampilkan Tabel (Ganti $this->col)
Tables\Columns\TextColumn::make('nip')->label('NIP')->default('-'),
Tables\Columns\TextColumn::make('name')->label('Nama')->searchable(),
Tables\Columns\BadgeColumn::make('status')
    ->colors([
        'danger' => 'Inactive',
        'success' => 'Active',
    ]),

// Membuat Form Input (Ganti $this->col)
Forms\Components\TextInput::make('nip')
    ->unique(ignoreRecord: true),
Forms\Components\CheckboxList::make('platform')
    ->label('Jenis Pengujian')
    ->options([
        'Mutu Pestisida' => 'Mutu Pestisida',
        'Residu Pestisida' => 'Residu Pestisida',
        'Pupuk Organik' => 'Pupuk Organik',
        // ... dst
    ]),