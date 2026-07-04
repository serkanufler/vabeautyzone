<?php

namespace App\Models;

use App\Models\Concerns\HasTranslatableFields;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PortfolioCategory extends Model
{
    use HasTranslatableFields;

    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];

    protected $casts = [
        'name' => 'array',
    ];

    protected static function booted()
    {
        static::saving(function (PortfolioCategory $category) {
            if (empty($category->slug)) {
                $baseName = is_array($category->name)
                    ? ($category->name['tr'] ?? collect($category->name)->first(fn ($v) => ! empty($v)) ?? 'kategori')
                    : ($category->name ?: 'kategori');

                $slug = Str::slug($baseName) ?: Str::random(8);

                // Aynı slug'tan varsa sonuna sayı ekleyerek benzersiz yap
                $original = $slug;
                $i = 1;
                while (static::where('slug', $slug)->where('id', '!=', $category->id ?? 0)->exists()) {
                    $slug = $original . '-' . $i++;
                }

                $category->slug = $slug;
            }
        });
    }

    /**
     * Girilen isme (herhangi bir dildeki karşılığına) göre mevcut bir
     * kategori bulur; yoksa "tr" dilinde yeni bir kategori oluşturur.
     * Portfolio formunda serbest yazılan kategori isimlerini, sabit
     * bir "slug" kimliğine bağlamak için kullanılır.
     */
    public static function findOrCreateByName(string $typedName): self
    {
        $typedName = trim($typedName);
        $needle = mb_strtolower($typedName);

        $existing = static::all()->first(function (self $category) use ($needle) {
            $names = $category->name ?? [];
            foreach ($names as $value) {
                if (mb_strtolower(trim((string) $value)) === $needle) {
                    return true;
                }
            }
            return false;
        });

        if ($existing) {
            return $existing;
        }

        return static::create([
            'name' => ['tr' => $typedName],
            'sort_order' => 0,
        ]);
    }
}
