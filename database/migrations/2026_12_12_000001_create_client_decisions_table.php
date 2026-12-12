<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Ordered log of operator decisions (approve / reject card, redirect, OTP, Nafath)
 * pushed to the waiting customer over Server-Sent Events.
 *
 * `seq` is a per-client, strictly increasing sequence number allocated under a row
 * lock on the client, so the customer applies decisions in the exact order the
 * operators made them and can resume after a dropped connection (Last-Event-ID).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_decisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('clients')->cascadeOnDelete();
            $table->unsignedInteger('seq');
            $table->string('type', 32);
            // What the waiting screen should do: 0 keep waiting, 1 proceed, 2 card rejected.
            $table->unsignedTinyInteger('status')->default(0);
            $table->unsignedSmallInteger('end_point')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique(['client_id', 'seq']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_decisions');
    }
};
