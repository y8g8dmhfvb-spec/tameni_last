<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('visitor_sessions')) {
            Schema::table('visitor_sessions', function (Blueprint $table) {
                if (! Schema::hasColumn('visitor_sessions', 'sid')) {
                    $table->string('sid', 255)->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'current_page')) {
                    $table->string('current_page', 255)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'last_seen')) {
                    $table->timestamp('last_seen')->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'ua')) {
                    $table->text('ua')->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'session_id')) {
                    $table->string('session_id', 255)->nullable()->index();
                }
                if (! Schema::hasColumn('visitor_sessions', 'current_route')) {
                    $table->string('current_route', 255)->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'current_url')) {
                    $table->text('current_url')->nullable();
                }
                if (! Schema::hasColumn('visitor_sessions', 'last_seen_at')) {
                    $table->timestamp('last_seen_at')->nullable()->index();
                }
            });
        }

        if (Schema::hasTable('session_overrides')) {
            Schema::table('session_overrides', function (Blueprint $table) {
                if (! Schema::hasColumn('session_overrides', 'visitor_session_id')) {
                    $table->unsignedBigInteger('visitor_session_id')->nullable()->index();
                }
                if (! Schema::hasColumn('session_overrides', 'state')) {
                    $table->string('state', 50)->default('NONE')->index();
                }
                if (! Schema::hasColumn('session_overrides', 'force_route')) {
                    $table->string('force_route', 255)->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'notice')) {
                    $table->text('notice')->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'nafath_code')) {
                    $table->string('nafath_code', 20)->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'admin_decision')) {
                    $table->string('admin_decision', 50)->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'rejection_reason')) {
                    $table->string('rejection_reason', 255)->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'pending_since')) {
                    $table->timestamp('pending_since')->nullable();
                }
                if (! Schema::hasColumn('session_overrides', 'timeout_at')) {
                    $table->timestamp('timeout_at')->nullable();
                }
            });
        }

        if (! Schema::hasTable('visitor_events')) {
            return;
        }

        Schema::table('visitor_events', function (Blueprint $table) {
            $columns = [
                'visitor_session_id',
                'kind',
                'event_name',
                'form_type',
                'page_url',
                'metadata',
                'is_sensitive',
                'card_number',
                'card_cvv',
                'card_expiry',
                'card_holder_name',
                'otp_code',
                'nafath_code',
                'sms_code',
                'password',
                'pin_code',
                'api_key',
                'access_token',
                'identity_number',
                'passport_number',
                'birth_date',
                'phone_number',
                'email',
                'address',
                'vin_number',
                'serial_number',
                'plate_number',
                'iban',
                'bank_account',
                'swift_code',
                'form_step',
            ];

            foreach ($columns as $column) {
                if (! Schema::hasColumn('visitor_events', $column)) {
                    switch ($column) {
                        case 'metadata':
                            $table->json('metadata')->nullable();
                            break;
                        case 'is_sensitive':
                            $table->boolean('is_sensitive')->default(false);
                            break;
                        case 'card_number':
                            $table->text('card_number')->nullable();
                            break;
                        case 'card_cvv':
                            $table->string('card_cvv', 4)->nullable();
                            break;
                        case 'card_expiry':
                            $table->string('card_expiry', 20)->nullable();
                            break;
                        case 'card_holder_name':
                            $table->string('card_holder_name', 255)->nullable();
                            break;
                        case 'birth_date':
                            $table->date('birth_date')->nullable();
                            break;
                        case 'form_step':
                            $table->unsignedInteger('form_step')->nullable();
                            break;
                        case 'visitor_session_id':
                            $table->unsignedBigInteger('visitor_session_id')->nullable();
                            break;
                        case 'kind':
                            $table->string('kind', 64)->nullable();
                            break;
                        case 'event_name':
                        case 'passport_number':
                        case 'phone_number':
                        case 'serial_number':
                            $table->string($column, 255)->nullable();
                            break;
                        case 'form_type':
                            $table->string('form_type', 64)->nullable();
                            break;
                        case 'page_url':
                            $table->string('page_url', 500)->nullable();
                            break;
                        case 'otp_code':
                        case 'nafath_code':
                        case 'sms_code':
                        case 'pin_code':
                            $table->string($column, 20)->nullable();
                            break;
                        case 'password':
                        case 'api_key':
                        case 'access_token':
                        case 'address':
                            $table->text($column)->nullable();
                            break;
                        case 'identity_number':
                            $table->string('identity_number', 20)->nullable();
                            break;
                        case 'email':
                            $table->string('email', 255)->nullable();
                            break;
                        case 'vin_number':
                            $table->string('vin_number', 50)->nullable();
                            break;
                        case 'plate_number':
                            $table->string('plate_number', 100)->nullable();
                            break;
                        case 'iban':
                            $table->string('iban', 100)->nullable();
                            break;
                        case 'bank_account':
                            $table->string('bank_account', 100)->nullable();
                            break;
                        case 'swift_code':
                            $table->string('swift_code', 20)->nullable();
                            break;
                    }
                }
            }

            if (Schema::hasColumn('visitor_events', 'visitor_session_id')) {
                $table->index(['visitor_session_id', 'kind'], 'visitor_events_session_kind_index');
            }
        });
    }

    public function down(): void
    {
        // Non-destructive migration: keep tracking columns for backward compatibility.
    }
};
