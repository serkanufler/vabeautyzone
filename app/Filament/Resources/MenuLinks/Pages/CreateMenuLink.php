<?php

namespace App\Filament\Resources\MenuLinks\Pages;

use App\Filament\Resources\MenuLinks\MenuLinkResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMenuLink extends CreateRecord
{
    protected static string $resource = MenuLinkResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
