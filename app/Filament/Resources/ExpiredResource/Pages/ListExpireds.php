<?php

namespace App\Filament\Resources\ExpiredResource\Pages;

use App\Filament\Resources\ExpiredResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExpireds extends ListRecords
{
    protected static string $resource = ExpiredResource::class;

    protected static ?string $title = 'Expired Products List';
    protected static ?string $breadcrumb = 'Expired Producta List';
    // protected static ?string $navigationLabel = 'Create New User';

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
