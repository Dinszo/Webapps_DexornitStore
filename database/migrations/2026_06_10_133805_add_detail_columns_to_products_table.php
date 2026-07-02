<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'emoji')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('emoji')->nullable()->after('name');
            });
        }

        if (! Schema::hasColumn('products', 'category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('category')->nullable()->after('emoji');
            });
        }

        if (! Schema::hasColumn('products', 'short_description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('short_description')->nullable()->after('category');
            });
        }

        if (! Schema::hasColumn('products', 'full_description')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('full_description')->nullable()->after('short_description');
            });
        }

        if (! Schema::hasColumn('products', 'warranty')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('warranty')->nullable()->after('full_description');
            });
        }

        if (! Schema::hasColumn('products', 'terms_conditions')) {
            Schema::table('products', function (Blueprint $table) {
                $table->text('terms_conditions')->nullable()->after('warranty');
            });
        }

        if (! Schema::hasColumn('products', 'status')) {
            Schema::table('products', function (Blueprint $table) {
                $table->boolean('status')->default(true)->after('terms_conditions');
            });
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $columns = [
                'emoji',
                'category',
                'short_description',
                'full_description',
                'warranty',
                'terms_conditions',
                'status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};