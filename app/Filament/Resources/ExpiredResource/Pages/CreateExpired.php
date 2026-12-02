<?php

namespace App\Filament\Resources\ExpiredResource\Pages;

use App\Filament\Resources\ExpiredResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateExpired extends CreateRecord
{
    protected static string $resource = ExpiredResource::class;
}
