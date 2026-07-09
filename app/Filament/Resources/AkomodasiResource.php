<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AkomodasiResource\Pages;
use App\Models\Akomodasi;
use App\Models\Destinasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;


class AkomodasiResource extends Resource
{
    protected static ?string $model = Akomodasi::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationLabel = 'Accommodation';
    protected static ?string $pluralLabel = 'Accommodation';
    protected static ?string $modelLabel = 'Accommodation';

    public static function getSlug(): string
    {
        return 'accommodation';
    }


    public static function form(Form $form): Form
    {
        return $form->schema([

            Forms\Components\TextInput::make('nama_akomodasi')
                ->label('Accommodation Name')
                ->required(),

            Forms\Components\Select::make('jenis')
                ->label('Type')
                ->options([
                    'Hotel' => 'Hotel',
                    'Villa' => 'Villa',
                ])
                ->required(fn(string $context) => $context === 'create')
                ->native(false),

            Forms\Components\Select::make('id_destinasi')
                ->label('Destination')
                ->options(
                    Destinasi::orderBy('desa')->pluck('desa', 'id_destinasi')
                )
                ->required(),

            Forms\Components\Textarea::make('deskripsi')
                ->label('Description'),

            Forms\Components\Textarea::make('alamat')
                ->label('Address'),

            Forms\Components\Textarea::make('link_maps')
                ->label('Google Maps'),

            // =========================
            // FOTO + HARGA OTA 
            // =========================
            Grid::make(2)->schema([

                // FOTO AKOMODASI (KIRI)
                Forms\Components\Repeater::make('foto')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('filename')
                            ->label('Path Foto')
                            ->placeholder('assets/file-name.jpg')
                            ->required(),
                    ])
                    ->minItems(1)
                    ->maxItems(5)
                    ->columnSpan(1)
                    ->label('Accommodation Photos'),

                // HARGA OTA 
                Forms\Components\Repeater::make('hargaOta')
                    ->relationship('hargaOtaAll')
                    ->schema([
                        Forms\Components\Select::make('nama_ota')
                            ->options([
                                'agoda'     => 'Agoda',
                                'traveloka' => 'Traveloka',
                                'trip'      => 'Trip.com',
                                'booking'   => 'Booking.com',
                            ])
                            ->label('OTA Name')
                            ->required(),

                        Forms\Components\TextInput::make('logo_ota')
                            ->label('OTA Logo (path)')
                            ->placeholder('assets/logo-ota.png')
                            ->required(),

                        Forms\Components\TextInput::make('harga')
                            ->label('Price')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),

                        Forms\Components\TextInput::make('link_booking')
                            ->label('Link')
                            ->url()
                            ->required(),

                        Forms\Components\Toggle::make('is_active')
                            ->default(true),
                    ])
                    ->columnSpan(1)
                    ->label('OTA Prices'),
            ]),

            // =========================
            // FASILITAS
            // =========================
            Section::make('Facilities')
                ->schema([
                    Forms\Components\CheckboxList::make('fasilitas')
                        ->label('Facilities')
                        ->relationship('fasilitas', 'nama_fasilitas')
                        ->columns(2),
                ])
                ->compact(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_akomodasi')->searchable()
                ->label('Accommodation'),

                Tables\Columns\TextColumn::make('jenis')
                ->label('Type'),

                Tables\Columns\TextColumn::make('destinasi.desa')
                ->label('Destination'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAkomodasis::route('/'),
            'create' => Pages\CreateAkomodasi::route('/create'),
            'edit'   => Pages\EditAkomodasi::route('/{record}/edit'),
        ];
    }
}
