
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->string('endpoint_hash', 64)->nullable()->after('endpoint');
        });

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

        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->unique('endpoint_hash');
        });
    }

    public function down(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->dropUnique(['endpoint_hash']);
            $table->dropColumn('endpoint_hash');
        });
    }
};
