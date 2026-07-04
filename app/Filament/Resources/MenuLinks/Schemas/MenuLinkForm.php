<?php

namespace App\Filament\Resources\MenuLinks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MenuLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Yazı Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('label.tr')->label('Yazı (TR)')->maxLength(255),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('label.ru')->label('Yazı (RU)')->maxLength(255),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('label.en')->label('Yazı (EN)')->maxLength(255),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('label.de')->label('Yazı (DE)')->maxLength(255),
                    ]),
                ]),

            TextInput::make('url')
                ->label('Bağlantı (URL)')
                ->required()
                ->maxLength(255)
                ->placeholder('Örn: #about veya https://...'),

            Select::make('location')
                ->label('Nerede Görünsün')
                ->options([
                    'nav' => 'Üst Menü (Navigasyon)',
                    'footer' => 'Footer',
                    'cta' => 'Buton (Call to Action)',
                ])
                ->default('nav')
                ->required(),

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
