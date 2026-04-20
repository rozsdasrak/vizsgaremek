<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('ad_views')) {
            Schema::create('ad_views', function (Blueprint $table) {
                $table->increments('id');
                $table->integer('user_id');
                $table->integer('ad_id');
                $table->timestamp('viewed_at')->useCurrent();

                $table->unique(['user_id', 'ad_id'], 'unique_user_ad_view');
                $table->foreign('user_id')->references('user_id')->on('users')->onDelete('cascade');
                $table->foreign('ad_id')->references('ad_id')->on('ads')->onDelete('cascade');
            });
        }

        if (Schema::hasTable('messages')) {
            $this->createIndexIfMissing(
                'messages',
                'idx_messages_ad_sender_receiver_created',
                'CREATE INDEX idx_messages_ad_sender_receiver_created ON messages (ad_id, sender_id, receiver_id, created_at)'
            );

            $this->createIndexIfMissing(
                'messages',
                'idx_messages_receiver_is_read',
                'CREATE INDEX idx_messages_receiver_is_read ON messages (receiver_id, is_read)'
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('messages')) {
            $this->dropIndexIfExists('messages', 'idx_messages_ad_sender_receiver_created');
            $this->dropIndexIfExists('messages', 'idx_messages_receiver_is_read');
        }
    }

    private function createIndexIfMissing(string $table, string $indexName, string $createStatement): void
    {
        if (!$this->indexExists($table, $indexName)) {
            DB::statement($createStatement);
        }
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if ($this->indexExists($table, $indexName)) {
            DB::statement("DROP INDEX {$indexName} ON {$table}");
        }
    }

    private function indexExists(string $table, string $indexName): bool
    {
        if (DB::getDriverName() !== 'mysql') {
            return false;
        }

        $databaseName = DB::getDatabaseName();

        $result = DB::selectOne(
            'SELECT COUNT(*) as aggregate
            FROM information_schema.statistics
            WHERE table_schema = ?
            AND table_name = ?
            AND index_name = ?',
            [$databaseName, $table, $indexName]
        );

        return (int) ($result->aggregate ?? 0) > 0;
    }
};
