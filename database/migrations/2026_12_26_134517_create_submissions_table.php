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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete()
            ;
            $table->string('type');         // wfh | leave | official_duty | early_leave | data_change
            $table->string('option')
                ->nullable()
            ;                               // start | end | sick | errand | half_day|start | half_day_end | full_day | <nama kolom>
            $table->date('date');
            $table->time('time')
                ->nullable()
            ;               
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->text('reason')->nullable();
            $table->string('attachment')->nullable();
            $table->json('payload')->nullable();            // ubah data:field, old, new
            $table->string('status')->default('pending');   // pending | approved | rejected
            $table->foreignId('reviewed_by')->nullable()->coonstrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_note')->nullable();
            $table->timestamp('seen_at')->nullable();
            $table->timestamps();

            $table->index([
                'user_id',
                'status'
            ]);
            $table->index([
                'type',
                'date'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
