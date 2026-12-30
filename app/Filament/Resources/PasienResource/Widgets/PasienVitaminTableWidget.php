<?php

namespace App\Filament\Resources\PasienResource\Widgets;

use App\Models\Pemeriksaan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Model;

class PasienVitaminTableWidget extends BaseWidget
{
    public ?Model $record = null;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Pemeriksaan::query()
                    ->where('pasien_id', $this->record?->id)
                    ->whereHas('vitamin')
                    ->with('vitamin')
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal_pemeriksaan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('vitamin.nama')
                    ->label('Vitamin / PMT')
                    ->badge()
                    ->color('success')
                    ->listWithLineBreaks(),

                Tables\Columns\TextColumn::make('kader')
                    ->label('Dicatat Oleh')
                    ->getStateUsing(fn (Pemeriksaan $record) => $record->user?->name ?? '-'),
            ])
            ->paginated(false);
    }
}
