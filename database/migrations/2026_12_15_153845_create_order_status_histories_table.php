<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $statuses = [
            'Menunggu Konfirmasi',
            'Dikonfirmasi',
            'Diproses',
            'Selesai',
            'Dibatalkan',
        ];

        Schema::create('order_status_histories', function (Blueprint $table) use ($statuses) {
            $table->id();
            $table->foreignId('order_id')
                ->constrained('orders')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('admin_id')
                ->nullable()
                ->constrained('admins')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->enum('old_status', $statuses)->nullable();
            $table->enum('new_status', $statuses);
            $table->text('note')->nullable();
            $table->timestamp('changed_at')->useCurrent();

            $table->index(['order_id', 'changed_at'], 'idx_history_order_time');
            $table->index(['new_status', 'changed_at'], 'idx_history_status_time');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_histories');
    }
};
