<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Check if an index exists on a table (database-agnostic).
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $connection = Schema::getConnection();
        $doctrineSchemaManager = $connection->getDoctrineSchemaManager();
        
        try {
            $indexes = $doctrineSchemaManager->listTableIndexes($table);
            return isset($indexes[$indexName]);
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop old columns if they exist (in separate schema block)
        Schema::table('digital_stocks', function (Blueprint $table) {
            if (Schema::hasColumn('digital_stocks', 'content_type')) {
                $table->dropColumn('content_type');
            }
            if (Schema::hasColumn('digital_stocks', 'content_value')) {
                $table->dropColumn('content_value');
            }
        });
        
        // Add new columns for flexible account management
        Schema::table('digital_stocks', function (Blueprint $table) {
            if (!Schema::hasColumn('digital_stocks', 'account_type')) {
                $table->enum('account_type', ['credentials', 'license'])
                    ->after('product_variant_id')
                    ->comment('Type: credentials (email/username+password) or license (code only)');
            }
            
            if (!Schema::hasColumn('digital_stocks', 'username')) {
                $table->string('username', 255)->nullable()->after('account_type');
            }
            if (!Schema::hasColumn('digital_stocks', 'email')) {
                $table->string('email', 255)->nullable()->after('username');
            }
            if (!Schema::hasColumn('digital_stocks', 'password')) {
                $table->string('password', 255)->nullable()->after('email');
            }
            if (!Schema::hasColumn('digital_stocks', 'license_code')) {
                $table->string('license_code', 255)->nullable()->after('password');
            }
            if (!Schema::hasColumn('digital_stocks', 'notes')) {
                $table->text('notes')->nullable()->after('license_code');
            }
        });
        
        // Add indexes for better performance
        Schema::table('digital_stocks', function (Blueprint $table) {
            try {
                if (!$this->indexExists('digital_stocks', 'digital_stocks_product_variant_id_idx')) {
                    $table->index('product_variant_id', 'digital_stocks_product_variant_id_idx');
                }
            } catch (\Exception $e) {
                // Index might already exist, continue
            }
            
            try {
                if (!$this->indexExists('digital_stocks', 'digital_stocks_status_idx')) {
                    $table->index('status', 'digital_stocks_status_idx');
                }
            } catch (\Exception $e) {
                // Index might already exist, continue
            }
            
            try {
                if (!$this->indexExists('digital_stocks', 'variant_status_idx')) {
                    $table->index(['product_variant_id', 'status'], 'variant_status_idx');
                }
            } catch (\Exception $e) {
                // Index might already exist, continue
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('digital_stocks', function (Blueprint $table) {
            // Remove new columns
            $table->dropColumn([
                'account_type',
                'username',
                'email',
                'password',
                'license_code',
                'notes'
            ]);
            
            // Drop indexes - Laravel will handle the foreign key index automatically
            $table->dropIndex('digital_stocks_product_variant_id_idx');
            $table->dropIndex('digital_stocks_status_idx');
            // Note: variant_status_idx cannot be dropped because it's used by the foreign key
            // This is acceptable as it's a composite index that improves performance
        });
        
        // Restore old columns
        Schema::table('digital_stocks', function (Blueprint $table) {
            $table->enum('content_type', ['voucher_code', 'license_key', 'download_link'])
                ->after('product_variant_id');
            $table->text('content_value')->after('content_type');
        });
    }
};
