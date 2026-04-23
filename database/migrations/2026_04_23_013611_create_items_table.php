<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();

            $table->string('name', 100);
            $table->enum('category', ['materai', 'voucher']);
            $table->string('unit', 3)->default('pcs');
            $table->integer('min_stock')->default(0);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // INDEX (biar sama seperti SQL dump)
            $table->index('category');
            $table->index('created_by');
            $table->index('updated_by');

            // FOREIGN KEY (INI YANG BIKIN DROPDOWN PHP MYADMIN MUNCUL)
            $table->foreign('created_by')
                ->references('id')->on('users')
                ->nullOnDelete();

            $table->foreign('updated_by')
                ->references('id')->on('users')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
