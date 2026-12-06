<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('push_subscriptions', 'endpoint_hash')) {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->string('endpoint_hash', 64)->nullable()->after('endpoint');
            });
        }

        DB::table('push_subscriptions')
            ->whereNull('endpoint_hash')
            ->orderBy('id')
            ->each(function ($subscription) {
                DB::table('push_subscriptions')
                    ->where('id', $subscription->id)
                    ->update([
                        'endpoint_hash' => hash('sha256', $subscription->endpoint),
                    ]);
            });

        $indexExists = collect(DB::select(
            "SHOW INDEX FROM push_subscriptions WHERE Key_name = 'push_subscriptions_endpoint_hash_unique'"
        ))->isNotEmpty();

        if (!$indexExists) {
            Schema::table('push_subscriptions', function (Blueprint $table) {
                $table->unique('endpoint_hash');
            });
        }
    }

    public function down(): void
    {
        // Tidak menghapus kolom karena mungkin sudah digunakan migration lain.
    }
};