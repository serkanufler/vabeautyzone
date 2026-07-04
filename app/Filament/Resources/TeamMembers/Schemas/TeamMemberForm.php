<?php

namespace App\Filament\Resources\TeamMembers\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class TeamMemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('photo')
                ->label('Fotoğraf')
                ->image()
                ->directory('team')
                ->disk('public')
                ->imageEditor(),

            TextInput::make('name')
                ->label('Ad Soyad')
                ->required()
                ->maxLength(255)
                ->helperText('Ad Soyad dile göre değişmez, tek bir kere girilir.'),

            Tabs::make('Ünvan / Biyografi Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('title.tr')->label('Ünvan (TR)')->maxLength(255),
                        Textarea::make('bio.tr')->label('Biyografi (TR)')->rows(4),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('title.ru')->label('Ünvan (RU)')->maxLength(255),
                        Textarea::make('bio.ru')->label('Biyografi (RU)')->rows(4),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('title.en')->label('Ünvan (EN)')->maxLength(255),
                        Textarea::make('bio.en')->label('Biyografi (EN)')->rows(4),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('title.de')->label('Ünvan (DE)')->maxLength(255),
                        Textarea::make('bio.de')->label('Biyografi (DE)')->rows(4),
                    ]),
                ]),

            TextInput::make('facebook_url')
                ->label('Facebook Linki')
                ->url()
                ->maxLength(255),

            TextInput::make('twitter_url')
                ->label('X / Twitter Linki')
                ->url()
                ->maxLength(255),

            TextInput::make('instagram_url')
                ->label('Instagram Linki')
                ->url()
                ->maxLength(255),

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
