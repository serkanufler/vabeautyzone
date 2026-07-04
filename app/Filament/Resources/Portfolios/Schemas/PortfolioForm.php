<?php

namespace App\Filament\Resources\Portfolios\Schemas;

use App\Models\PortfolioCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PortfolioForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            FileUpload::make('image')
                ->label('Galeri Görseli')
                ->image()
                ->directory('portfolio')
                ->disk('public')
                ->required()
                ->imageEditor(),

            TagsInput::make('categories')
                ->label('Kategoriler')
                ->placeholder('Kategori yazın ve Enter\'a basın')
                ->suggestions(fn () => PortfolioCategory::orderBy('sort_order')->get()
                    ->map(fn (PortfolioCategory $c) => $c->trans('name'))
                    ->filter()
                    ->values()
                    ->toArray())
                ->helperText('Var olan bir kategoriyi yazmaya başlayınca önerilecektir. Kategori isimlerinin farklı dillerdeki karşılıklarını "Galeri Kategorileri" bölümünden girebilirsiniz.')
                ->splitKeys(['Enter', ','])
                ->afterStateHydrated(function ($component, $state) {
                    if (empty($state)) {
                        return;
                    }

                    $names = PortfolioCategory::whereIn('slug', $state)
                        ->get()
                        ->map(fn (PortfolioCategory $c) => $c->trans('name'))
                        ->filter()
                        ->values()
                        ->toArray();

                    $component->state($names ?: $state);
                }),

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
