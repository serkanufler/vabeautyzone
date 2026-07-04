<?php

namespace App\Filament\Resources\BlogPosts\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BlogPostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('İçerik Dilleri')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Türkçe')->schema([
                        TextInput::make('title.tr')->label('Başlık (TR)')->maxLength(255),
                        TextInput::make('tag.tr')->label('Etiket (TR)')->maxLength(255),
                        RichEditor::make('content.tr')->label('İçerik (TR)'),
                    ]),
                    Tab::make('Русский')->schema([
                        TextInput::make('title.ru')->label('Başlık (RU)')->maxLength(255),
                        TextInput::make('tag.ru')->label('Etiket (RU)')->maxLength(255),
                        RichEditor::make('content.ru')->label('İçerik (RU)'),
                    ]),
                    Tab::make('English')->schema([
                        TextInput::make('title.en')->label('Başlık (EN)')->maxLength(255),
                        TextInput::make('tag.en')->label('Etiket (EN)')->maxLength(255),
                        RichEditor::make('content.en')->label('İçerik (EN)'),
                    ]),
                    Tab::make('Deutsch')->schema([
                        TextInput::make('title.de')->label('Başlık (DE)')->maxLength(255),
                        TextInput::make('tag.de')->label('Etiket (DE)')->maxLength(255),
                        RichEditor::make('content.de')->label('İçerik (DE)'),
                    ]),
                ]),

            FileUpload::make('image')
                ->label('Kapak Görseli')
                ->image()
                ->directory('blog')
                ->disk('public')
                ->imageEditor(),

            TextInput::make('author')
                ->label('Yazar')
                ->default('Admin')
                ->maxLength(255),

            DatePicker::make('published_at')
                ->label('Yayın Tarihi')
                ->default(now()),

            Toggle::make('is_active')
                ->label('Yayında')
                ->default(true),
        ]);
    }
}
