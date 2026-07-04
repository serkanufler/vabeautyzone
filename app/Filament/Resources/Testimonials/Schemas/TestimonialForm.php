<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('photo')
                ->label('Müşteri Fotoğrafı')
                ->image()
                ->directory('testimonials')
                ->disk('public')
                ->imageEditor(),

            TextInput::make('name')
                ->label('Ad Soyad')
                ->required()
                ->maxLength(255)
                ->helperText('Ad Soyad dile göre değişmez.'),

            Tabs::make('Yorum Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        Textarea::make('quote.tr')->label('Yorum (TR)')->rows(4),
                    ]),
                    Tab::make('Русский')->schema([
                        Textarea::make('quote.ru')->label('Yorum (RU)')->rows(4),
                    ]),
                    Tab::make('English')->schema([
                        Textarea::make('quote.en')->label('Yorum (EN)')->rows(4),
                    ]),
                    Tab::make('Deutsch')->schema([
                        Textarea::make('quote.de')->label('Yorum (DE)')->rows(4),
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
