<?php

namespace App\Filament\Resources\AboutUs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class AboutUsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Görsel')
                ->image()
                ->directory('about')
                ->disk('public')
                ->imageEditor(),

            Tabs::make('İçerik Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('title.tr')->label('Başlık (TR)')->maxLength(255),
                        Textarea::make('description.tr')->label('Açıklama (TR)')->rows(5),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('title.ru')->label('Başlık (RU)')->maxLength(255),
                        Textarea::make('description.ru')->label('Açıklama (RU)')->rows(5),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('title.en')->label('Başlık (EN)')->maxLength(255),
                        Textarea::make('description.en')->label('Açıklama (EN)')->rows(5),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('title.de')->label('Başlık (DE)')->maxLength(255),
                        Textarea::make('description.de')->label('Açıklama (DE)')->rows(5),
                    ]),
                ]),
        ]);
    }
}
