<?php

namespace App\Filament\Resources\ExpiredResource\Pages;

use App\Filament\Resources\ExpiredResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExpired extends EditRecord
{
    protected static string $resource = ExpiredResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
