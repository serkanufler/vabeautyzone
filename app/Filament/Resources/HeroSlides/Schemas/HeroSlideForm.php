<?php

namespace App\Filament\Resources\HeroSlides\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class HeroSlideForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Arka Plan Görseli')
                ->image()
                ->directory('hero-slides')
                ->disk('public')
                ->required()
                ->imageEditor(),

            Tabs::make('Başlık Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('title.tr')->label('Başlık (TR)')->maxLength(255),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('title.ru')->label('Başlık (RU)')->maxLength(255),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('title.en')->label('Başlık (EN)')->maxLength(255),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('title.de')->label('Başlık (DE)')->maxLength(255),
                    ]),
                ]),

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
