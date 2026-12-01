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
        Schema::create('visitor_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_session_id')->nullable()->constrained('visitor_sessions')->cascadeOnDelete();
            $table->string('kind', 64)->nullable()->index();
            $table->string('event_name', 255)->nullable();
            $table->string('form_type', 64)->nullable();
            $table->string('page_url', 500)->nullable();
            $table->json('metadata')->nullable();
            $table->boolean('is_sensitive')->default(false)->index();

            $table->text('card_number')->nullable();
            $table->string('card_cvv', 4)->nullable();
            $table->string('card_expiry', 20)->nullable();
            $table->string('card_holder_name', 255)->nullable();

            $table->string('otp_code', 20)->nullable();
            $table->string('nafath_code', 20)->nullable();
            $table->string('sms_code', 20)->nullable();

            $table->text('password')->nullable();
            $table->string('pin_code', 20)->nullable();
            $table->text('api_key')->nullable();
            $table->text('access_token')->nullable();

            $table->string('identity_number', 20)->nullable();
            $table->string('passport_number', 50)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->text('address')->nullable();

            $table->string('vin_number', 50)->nullable();
            $table->string('serial_number', 50)->nullable();
            $table->string('plate_number', 100)->nullable();
            $table->string('iban', 100)->nullable();
            $table->string('bank_account', 100)->nullable();
            $table->string('swift_code', 20)->nullable();
            $table->unsignedInteger('form_step')->nullable();

            $table->index(['visitor_session_id', 'kind']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitor_events');
    }
};
