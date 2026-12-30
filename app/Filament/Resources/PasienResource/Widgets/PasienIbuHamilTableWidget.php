<?php

namespace App\Filament\Resources\PasienResource\Widgets;

use App\Models\Pemeriksaan;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Model;

class PasienIbuHamilTableWidget extends BaseWidget
{
    public ?Model $record = null;
    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Pemeriksaan::query()
                    ->where('pasien_id', $this->record?->id)
            )
            ->columns([
                Tables\Columns\TextColumn::make('tanggal_pemeriksaan')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('berat_badan')
                    ->label('BB (kg)'),
                    
                Tables\Columns\TextColumn::make('tinggi_badan')
                    ->label('TB (cm)'),
                    
                Tables\Columns\TextColumn::make('tensi_darah')
                    ->label('Tensi')
                    ->default('-'),
                    
                Tables\Columns\TextColumn::make('lingkar_lengan')
                    ->label('LiLA (cm)')
                    ->default('-'),
                    
                Tables\Columns\TextColumn::make('tablet_tambah_darah')
                    ->label('TTD')
                    ->default('-'),
                    
                Tables\Columns\TextColumn::make('imunisasi_tetanus')
                    ->label('Tetanus')
                    ->default('-'),
                    
                Tables\Columns\TextColumn::make('hasil_lab')
                    ->label('Lab')
                    ->default('-')
                    ->wrap(),
                    
                Tables\Columns\TextColumn::make('hasil_usg')
                    ->label('USG')
                    ->default('-')
                    ->wrap(),
            ])
            ->paginated(false);
    }
}
