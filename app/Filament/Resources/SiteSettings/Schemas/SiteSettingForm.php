<?php

namespace App\Filament\Resources\SiteSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SiteSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('logo')
                ->label('Logo')
                ->image()
                ->directory('site')
                ->disk('public')
                ->imageEditor(),

            TextInput::make('phone')
                ->label('Telefon (Görüntülenen)')
                ->maxLength(255)
                ->placeholder('0348 254 6833'),

            TextInput::make('whatsapp_number')
                ->label('WhatsApp Numarası')
                ->maxLength(255)
                ->placeholder('905551234567')
                ->helperText('Başında + veya 0 OLMADAN, ülke koduyla birlikte yazın.'),

            TextInput::make('address')
                ->label('Adres')
                ->maxLength(255),

            TextInput::make('working_hours_weekday')
                ->label('Hafta İçi Çalışma Saati')
                ->maxLength(255)
                ->placeholder('10:00 - 22:00'),

            TextInput::make('working_hours_weekend')
                ->label('Hafta Sonu Çalışma Saati')
                ->maxLength(255)
                ->placeholder('Kapalı'),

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

            Textarea::make('map_embed')
                ->label('Google Harita Embed Kodu')
                ->rows(3)
                ->columnSpanFull()
                ->helperText('Google Maps > Paylaş > Harita Yerleştir kısmındaki iframe kodunu buraya yapıştırın.'),

            Tabs::make('Footer Metni Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('footer_text.tr')->label('Footer Metni (TR)')->maxLength(255),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('footer_text.ru')->label('Footer Metni (RU)')->maxLength(255),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('footer_text.en')->label('Footer Metni (EN)')->maxLength(255),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('footer_text.de')->label('Footer Metni (DE)')->maxLength(255),
                    ]),
                ]),
        ]);
    }
}
