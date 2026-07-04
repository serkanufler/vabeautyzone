<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Mevcut metin sütunlarını, dil bazlı (JSON) sütunlara çeviriyoruz.
     * Örn: "title" (string) -> "title" (json: {"tr": "eski metin"})
     * Mevcut Türkçe verileriniz kaybolmuyor, otomatik olarak "tr" anahtarına taşınıyor.
     */
    public function up(): void
    {
        $this->convertColumn('hero_slides', 'title');

        $this->convertColumn('about_us', 'title');
        $this->convertColumn('about_us', 'description');

        $this->convertColumn('services', 'title');
        $this->convertColumn('services', 'description');

        $this->convertColumn('price_categories', 'name');

        $this->convertColumn('price_items', 'name');

        $this->convertColumn('team_members', 'title');
        $this->convertColumn('team_members', 'bio');

        $this->convertColumn('testimonials', 'quote');

        $this->convertColumn('blog_posts', 'title');
        $this->convertColumn('blog_posts', 'content');
        $this->convertColumn('blog_posts', 'tag');

        $this->convertColumn('video_section', 'title');
        $this->convertColumn('video_section', 'description');

        $this->convertColumn('menu_links', 'label');

        $this->convertColumn('site_settings', 'footer_text');
    }

    private function convertColumn(string $table, string $column): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasColumn($table, $column)) {
            return;
        }

        // 1) Geçici sütun ekle
        $tempColumn = $column . '_i18n_tmp';
        Schema::table($table, function (Blueprint $t) use ($tempColumn) {
            $t->json($tempColumn)->nullable();
        });

        // 2) Mevcut veriyi {"tr": "eski değer"} formatında geçici sütuna taşı
        $rows = DB::table($table)->select('id', $column)->get();
        foreach ($rows as $row) {
            $oldValue = $row->{$column};
            $json = $oldValue !== null && $oldValue !== ''
                ? json_encode(['tr' => $oldValue], JSON_UNESCAPED_UNICODE)
                : null;

            DB::table($table)->where('id', $row->id)->update([$tempColumn => $json]);
        }

        // 3) Eski sütunu sil, geçici sütunu asıl isimle yeniden adlandır
        Schema::table($table, function (Blueprint $t) use ($column) {
            $t->dropColumn($column);
        });
        Schema::table($table, function (Blueprint $t) use ($tempColumn, $column) {
            $t->renameColumn($tempColumn, $column);
        });
    }

    public function down(): void
    {
        // Geri alma işlemi karmaşık veri kaybına yol açabileceğinden burada
        // sadece sütunları JSON olarak bırakıyoruz (geri dönüş desteklenmiyor).
    }
};
