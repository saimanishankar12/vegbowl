<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('menu_categories', function (Blueprint $table) {
            $table->integer('display_order')->default(0)->after('image');
            $table->boolean('is_active')->default(true)->after('display_order');
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->integer('display_order')->default(0)->after('name');
            $table->boolean('is_active')->default(true)->after('display_order');
        });
    }

    public function down()
    {
        Schema::table('menu_categories', function (Blueprint $table) {
            $table->dropColumn(['display_order', 'is_active']);
        });

        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropColumn(['display_order', 'is_active']);
        });
    }
};