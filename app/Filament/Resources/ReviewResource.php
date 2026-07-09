<?php

namespace App\Filament\Resources;

use App\Models\Ulasan;
use Filament\Resources\Resource;
use Filament\Tables;
use App\Filament\Resources\ReviewResource\Pages;

class ReviewResource extends Resource
{
    protected static ?string $model = Ulasan::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationLabel = 'Reviews';
    protected static ?string $pluralLabel = 'Reviews';
    protected static ?string $modelLabel = 'Reviews';
    protected static ?int $navigationSort = 1;

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('tanggal_ulasan', 'desc')
            ->columns([

                // USER
                Tables\Columns\TextColumn::make('user.name')
                    ->label('User')
                    ->searchable()
                    ->sortable(),

                // AKOMODASI
                Tables\Columns\TextColumn::make('akomodasi.nama_akomodasi')
                    ->label('Accommodation')
                    ->searchable()
                    ->sortable(),

                // RATING
                Tables\Columns\TextColumn::make('rating')
                    ->label('Rating')
                    ->badge()
                    ->color(fn($state) => match (true) {
                        $state >= 4 => 'success',
                        $state == 3 => 'warning',
                        default => 'danger',
                    }),

                // KOMENTAR
                Tables\Columns\TextColumn::make('komentar')
                    ->label('Review')
                    ->limit(80)
                    ->wrap()
                    ->tooltip(fn($state) => $state),

                // FOTO ULASAN 
                Tables\Columns\ImageColumn::make('foto.link_foto')
                    ->label('Photos')
                    ->stacked()
                    ->limit(3)
                    ->size(60)
                    ->getStateUsing(function ($record) {
                        return $record->foto
                            ->map(fn($foto) => asset('storage/' . $foto->link_foto))
                            ->toArray();
                    }),

                // TANGGAL
                Tables\Columns\TextColumn::make('tanggal_ulasan')
                    ->label('Date')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('rating')
                    ->options([
                        5 => '★★★★★',
                        4 => '★★★★',
                        3 => '★★★',
                        2 => '★★',
                        1 => '★',
                    ]),

                Tables\Filters\SelectFilter::make('akomodasi')
                    ->relationship('akomodasi', 'nama_akomodasi'),
            ])

            ->actions([
                Tables\Actions\DeleteAction::make()
                    ->label('Delete')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Delete Review')
                    ->modalDescription(
                        'Are you sure you want to delete this review and all its photos? This action cannot be undone.'
                    ),
            ])

            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
        ];
    }
}
