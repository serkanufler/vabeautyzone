<?php

namespace App\Filament\Resources\Brands\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BrandForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('logo')
                ->label('Marka Logosu')
                ->image()
                ->directory('brands')
                ->disk('public')
                ->required()
                ->imageEditor(),

            TextInput::make('name')
                ->label('Marka Adı')
                ->maxLength(255)
                ->helperText('Sadece admin panelde görünür, sitede sadece logo gösterilir.'),

            TextInput::make('website_url')
                ->label('Marka Web Sitesi (opsiyonel)')
                ->url()
                ->maxLength(255)
                ->helperText('Girerseniz, logoya tıklandığında bu siteye yönlendirir.'),

            TextInput::make('sort_order')
                ->label('Sıra No')
                ->numeric()
                ->default(0)
                ->required(),

            Toggle::make('is_active')
                ->label('Yayında')
                ->default(true),
        ]);
    }
}
