<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('İçerik Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('title.tr')->label('Başlık (TR)')->maxLength(255),
                        Textarea::make('description.tr')->label('Açıklama (TR)')->rows(4),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('title.ru')->label('Başlık (RU)')->maxLength(255),
                        Textarea::make('description.ru')->label('Açıklama (RU)')->rows(4),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('title.en')->label('Başlık (EN)')->maxLength(255),
                        Textarea::make('description.en')->label('Açıklama (EN)')->rows(4),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('title.de')->label('Başlık (DE)')->maxLength(255),
                        Textarea::make('description.de')->label('Açıklama (DE)')->rows(4),
                    ]),
                ]),

            FileUpload::make('image')
                ->label('Görsel')
                ->image()
                ->directory('services')
                ->disk('public')
                ->imageEditor(),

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
