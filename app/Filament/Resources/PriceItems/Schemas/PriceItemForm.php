<?php

namespace App\Filament\Resources\PriceItems\Schemas;

use App\Models\PriceCategory;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PriceItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('price_category_id')
                ->label('Fiyat Kategorisi')
                ->options(fn () => PriceCategory::orderBy('sort_order')->get()
                    ->mapWithKeys(fn (PriceCategory $cat) => [$cat->id => $cat->trans('name')]))
                ->required()
                ->searchable()
                ->preload(),

            Tabs::make('Hizmet Adı Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('name.tr')->label('Hizmet Adı (TR)')->maxLength(255),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('name.ru')->label('Hizmet Adı (RU)')->maxLength(255),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('name.en')->label('Hizmet Adı (EN)')->maxLength(255),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('name.de')->label('Hizmet Adı (DE)')->maxLength(255),
                    ]),
                ]),

            TextInput::make('price')
                ->label('Fiyat')
                ->numeric()
                ->prefix('₺')
                ->required(),

            TextInput::make('sort_order')
                ->label('Sıra No')
                ->numeric()
                ->default(0)
                ->required(),
        ]);
    }
}
