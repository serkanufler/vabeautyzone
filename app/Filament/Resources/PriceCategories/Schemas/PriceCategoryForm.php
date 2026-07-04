<?php

namespace App\Filament\Resources\PriceCategories\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PriceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('icon')
                ->label('İkon')
                ->image()
                ->directory('price-icons')
                ->disk('public')
                ->imageEditor(),

            Tabs::make('Kategori Adı Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('name.tr')->label('Kategori Adı (TR)')->maxLength(255),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('name.ru')->label('Kategori Adı (RU)')->maxLength(255),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('name.en')->label('Kategori Adı (EN)')->maxLength(255),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('name.de')->label('Kategori Adı (DE)')->maxLength(255),
                    ]),
                ]),

            TextInput::make('sort_order')
                ->label('Sıra No')
                ->numeric()
                ->default(0)
                ->required(),
        ]);
    }
}
