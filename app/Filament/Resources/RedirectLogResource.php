<?php

namespace App\Filament\Resources;

use App\Models\RedirectLog;
use Filament\Forms;
use Filament\Tables;
use Filament\Resources\Resource;
use App\Filament\Resources\RedirectLogResource\Pages;

class RedirectLogResource extends Resource
{
    protected static ?string $model = RedirectLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Redirect Analytics';
    protected static ?int $navigationSort = 1;

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Time')
                    ->dateTime('d M Y H:i')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_ota')
                    ->label('OTA Name')
                    ->badge()
                    ->color(fn (string $state) => match ($state) {
                        'agoda' => 'success',
                        'booking' => 'primary',
                        'traveloka' => 'warning',
                        'trip' => 'info',
                        default => 'gray',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('id_akomodasi')
                    ->label('Accommodation ID')
                    ->sortable(),

                Tables\Columns\TextColumn::make('id_user')
                    ->label('User')
                    ->formatStateUsing(fn ($state) => $state ? 'User #' . $state : 'Guest')
                    ->badge(),

                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP Address')
                    ->toggleable(isToggledHiddenByDefault: true),

                Tables\Columns\TextColumn::make('user_agent')
                    ->label('Device / Browser')
                    ->limit(40)
                    ->tooltip(fn ($state) => $state)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])

            ->filters([
                Tables\Filters\SelectFilter::make('nama_ota')
                    ->label('OTA')
                    ->options([
                        'agoda' => 'Agoda',
                        'booking' => 'Booking.com',
                        'traveloka' => 'Traveloka',
                        'trip' => 'Trip.com',
                    ]),

                Tables\Filters\Filter::make('created_at')
                    ->label('Date Range')
                    ->form([
                        Forms\Components\DatePicker::make('from')
                            ->label('From'),
                        Forms\Components\DatePicker::make('until')
                            ->label('Until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn ($q, $date) => $q->whereDate('created_at', '>=', $date)
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn ($q, $date) => $q->whereDate('created_at', '<=', $date)
                            );
                    }),
            ])

            // LOG = READ ONLY
            ->actions([])
            ->bulkActions([]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRedirectLogs::route('/'),
        ];
    }
}
