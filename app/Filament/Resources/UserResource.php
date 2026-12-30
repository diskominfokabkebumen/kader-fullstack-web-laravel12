<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationGroup = 'Manajemen Pengguna';
    
    protected static ?string $modelLabel = 'Pengguna';
    
    protected static ?string $pluralModelLabel = 'Daftar Akses';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Nama Lengkap')
                    ->required()
                    ->maxLength(255),

                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),

                TextInput::make('password')
                    ->password()
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->maxLength(255),

                Forms\Components\Hidden::make('role')
                    ->default('admin_puskesmas')
                    ->visible(fn (string $operation) => $operation === 'create' && auth()->user()?->role === 'super_admin'),

                Select::make('role')
                    ->label('Role Akses')
                    ->options(function (string $operation) {
                        if (auth()->user()?->role === 'admin_puskesmas') {
                            return ['kader' => 'Kader Kesehatan'];
                        }
                        return [
                            'super_admin' => 'Admin Dinkes',
                            'admin_puskesmas' => 'Admin Puskesmas',
                            'kader' => 'Kader Kesehatan',
                        ];
                    })
                    ->required()
                    ->default('kader')
                    ->visible(fn (string $operation) => !($operation === 'create' && auth()->user()?->role === 'super_admin'))
                    ->live(),

                // RELASI KE PUSKESMAS (Sesuai model User.php)
                Select::make('puskesmas_id')
                    ->label('Puskesmas Binaan')
                    ->relationship('puskesmas', 'nama_puskesmas') // Relasi 'puskesmas', label kolom 'nama_puskesmas'
                    ->searchable()
                    ->preload()
                    ->visible(fn (Forms\Get $get) => $get('role') !== 'super_admin' && auth()->user()?->role === 'super_admin')
                    ->required(fn (Forms\Get $get) => $get('role') !== 'super_admin' && auth()->user()?->role === 'super_admin'),

                // RELASI KE POSYANDU (Khusus Kader)
                Select::make('posyandu_id')
                    ->label('Posyandu Binaan')
                    ->relationship('posyandu', 'nama', function ($query) {
                        $user = auth()->user();
                        if ($user?->role !== 'super_admin' && $user?->puskesmas_id) {
                            $query->where('puskesmas_id', $user->puskesmas_id);
                        }
                    })
                    ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama} - Desa " . ($record->desa->nama ?? 'Unknown'))
                    ->searchable()
                    ->preload()
                    ->visible(fn (Forms\Get $get) => $get('role') === 'kader' || (auth()->user()?->role === 'admin_puskesmas'))
                    ->required(fn (Forms\Get $get) => $get('role') === 'kader' || (auth()->user()?->role === 'admin_puskesmas')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->searchable(),

                TextColumn::make('role')
                    ->label('Hak Akses')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'super_admin' => 'Admin Dinas',
                        'admin_puskesmas' => 'Admin Puskesmas',
                        'kader' => 'Kader Kesehatan',
                        default => $state,
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'super_admin' => 'danger',
                        'admin_puskesmas' => 'warning',
                        'kader' => 'success',
                        default => 'gray',
                    }),

                TextColumn::make('puskesmas.nama_puskesmas')
                    ->label('Puskesmas')
                    ->placeholder('-')
                    ->sortable(),

                TextColumn::make('posyandu.nama')
                    ->label('Posyandu')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->options([
                        'super_admin' => 'Admin Dinkes',
                        'admin_puskesmas' => 'Admin Puskesmas',
                        'kader' => 'Kader',
                    ]),

                SelectFilter::make('puskesmas_id')
                    ->label('Filter Puskesmas')
                    ->relationship('puskesmas', 'nama_puskesmas')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('desa_id')
                    ->label('Filter Desa (Kader)')
                    ->relationship('posyandu.desa', 'nama')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\Action::make('reset_password')
                    ->label('Reset Password')
                    ->icon('heroicon-o-key')
                    ->iconButton()
                    ->tooltip('Reset Password')
                    ->color('warning')
                    ->form([
                        TextInput::make('new_password')
                            ->label('Password Baru')
                            ->password()
                            ->required()
                            ->minLength(8)
                            ->confirmed(),
                        TextInput::make('new_password_confirmation')
                            ->label('Konfirmasi Password Baru')
                            ->password()
                            ->required(),
                    ])
                    ->action(function (User $record, array $data): void {
                        $record->update([
                            'password' => bcrypt($data['new_password']),
                        ]);
                    })
                    ->modalHeading('Reset Password Pengguna')
                    ->modalSubmitActionLabel('Simpan Password'),
                Tables\Actions\EditAction::make()->iconButton()->tooltip("Edit"),
            ])
            ->bulkActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    /**
     * Isolasi data berdasarkan Role yang login
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = auth()->user();

        // 1. Super Admin (Dinkes) -> Bisa lihat SEMUA user
        if ($user?->role === 'super_admin') {
            return $query;
        }

        // 2. Admin Puskesmas -> HANYA lihat Kader di Puskesmas miliknya
        if ($user?->role === 'admin_puskesmas') {
            return $query->where('puskesmas_id', $user->puskesmas_id)
                         ->where('role', 'kader');
        }

        // 3. Jika Role lain / tidak berhak -> Return kosong
        return $query->whereRaw('1 = 0');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
        ];
    }
}