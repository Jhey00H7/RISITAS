<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('order_number');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('email')->nullable()->after('last_name');
            $table->string('phone')->nullable()->after('email');
            $table->string('department')->nullable()->after('phone');
            $table->string('province')->nullable()->after('department');
            $table->string('district')->nullable()->after('province');
            $table->string('reference')->nullable()->after('district');
            $table->string('document_type')->nullable()->after('payment_method');
            $table->string('document_number')->nullable()->after('document_type');
            $table->string('document_name')->nullable()->after('document_number');
            $table->string('document_ruc')->nullable()->after('document_name');
            $table->string('document_address')->nullable()->after('document_ruc');
        });

        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','paid','preparing','shipped','delivered','cancelled') DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','paid','shipped','delivered','cancelled') DEFAULT 'pending'");

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'email',
                'phone',
                'department',
                'province',
                'district',
                'reference',
                'document_type',
                'document_number',
                'document_name',
                'document_ruc',
                'document_address',
            ]);
        });
    }
};
