<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('portfolio_categories') || ! Schema::hasColumn('portfolio_categories', 'name')) {
            return;
        }

        // "name" sütunu zaten JSON ise (daha önce çalıştırıldıysa) tekrar dönüştürme
        $sample = DB::table('portfolio_categories')->first();
        if ($sample && str_starts_with(trim((string) $sample->name), '{')) {
            return;
        }

        Schema::table('portfolio_categories', function (Blueprint $t) {
            $t->json('name_i18n_tmp')->nullable();
        });

        $rows = DB::table('portfolio_categories')->select('id', 'name')->get();
        foreach ($rows as $row) {
            $json = $row->name !== null && $row->name !== ''
                ? json_encode(['tr' => $row->name], JSON_UNESCAPED_UNICODE)
                : null;

            DB::table('portfolio_categories')->where('id', $row->id)->update(['name_i18n_tmp' => $json]);
        }

        Schema::table('portfolio_categories', function (Blueprint $t) {
            $t->dropColumn('name');
        });
        Schema::table('portfolio_categories', function (Blueprint $t) {
            $t->renameColumn('name_i18n_tmp', 'name');
        });
    }

    public function down(): void
    {
        // Geri dönüş desteklenmiyor.
    }
};
