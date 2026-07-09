<?php

namespace App\Filament\Resources\RedirectLogResource\Pages;

use App\Filament\Resources\RedirectLogResource;
use Filament\Resources\Pages\ListRecords;

class ListRedirectLogs extends ListRecords
{
    protected static string $resource = RedirectLogResource::class;

    protected function getHeaderActions(): array
    {
        // Tidak ada create / edit / delete
        return [];
    }
}
