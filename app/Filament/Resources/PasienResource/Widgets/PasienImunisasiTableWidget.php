<?php

namespace App\Filament\Resources\PasienResource\Widgets;

use App\Models\Pemeriksaan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;

class PasienImunisasiTableWidget extends BaseWidget
{
    public ?Model $record = null;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // We need to query pemeriksaan_imunisasi but TableWidget expects an Eloquent Builder.
                // We can query Pemeriksaan and join, OR better, since it's a display table, 
                // we can query the pivot if we had a model, or just use DB query builder?
                // Filament Table requires an Eloquent Builder if we use relationships or model.
                // Let's create a quick Eloquent query on `Pemeriksaan` that has `imunisasi`
                Pemeriksaan::query()
                    ->where('pasien_id', $this->record?->id)
                    ->whereHas('imunisasis')
                    ->with('imunisasis')
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal_pemeriksaan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('imunisasis.nama')
                    ->label('Jenis Imunisasi')
                    ->badge()
                    ->color('info')
                    ->listWithLineBreaks(),

                Tables\Columns\TextColumn::make('kader')
                    ->label('Dicatat Oleh')
                    ->getStateUsing(fn (Pemeriksaan $record) => $record->user?->name ?? '-'),
            ])
            ->paginated(false);
    }
}
