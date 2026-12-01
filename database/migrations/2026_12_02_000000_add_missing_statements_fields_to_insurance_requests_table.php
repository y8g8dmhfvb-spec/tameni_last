<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->date('birth_date')->nullable()->after('birth_date_statements');
            $table->string('car_plate_number_ar', 4)->nullable()->after('vehicle_model');
            $table->string('car_plate_text_ar', 5)->nullable()->after('car_plate_number_ar');
        });
    }

    public function down(): void
    {
        Schema::table('insurance_requests', function (Blueprint $table) {
            $table->dropColumn([
                'birth_date',
                'car_plate_number_ar',
                'car_plate_text_ar',
            ]);
        });
    }
};
