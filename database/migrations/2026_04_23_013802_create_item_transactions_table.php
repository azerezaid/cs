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
        Schema::create('item_transactions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('item_id');

            $table->enum('type', ['in', 'out']);
            $table->integer('quantity');
            $table->decimal('price', 15, 2)->nullable();
            $table->string('reference')->nullable();
            $table->text('note')->nullable();
            $table->enum('status', ['pending', 'approved'])->nullable();

            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();

            $table->timestamps();

            // INDEX (biar sama kayak dump kamu)
            $table->index('item_id');
            $table->index('type');
            $table->index('reference');
            $table->index('created_by');
            $table->index('updated_by');
            $table->index('created_at');
            $table->index('approved_by');

            // FOREIGN KEY
            $table->foreign('item_id')
                ->references('id')->on('items')
                ->cascadeOnDelete();

            $table->foreign('approved_by')
                ->references('id')->on('users')
                ->nullOnDelete();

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
        Schema::dropIfExists('item_transactions');
    }
};
