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
        Schema::table('event_catering', function (Blueprint $table) {
                   $table->renameColumn('name', 'event_name');
            $table->renameColumn('email', 'event_email');
            $table->renameColumn('phone', 'event_phone');
            $table->renameColumn('date', 'event_date');
            $table->renameColumn('time', 'event_time');
            $table->renameColumn('price_range', 'event_price_range');
            $table->renameColumn('quantity', 'event_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_catering', function (Blueprint $table) {
            //
        });
    }
};
