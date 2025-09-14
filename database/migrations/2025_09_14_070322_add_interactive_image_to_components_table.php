<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddInteractiveImageToComponentsTable extends Migration
{
    public function up()
    {
        Schema::table('components', function (Blueprint $table) {
            // Добавляем новую колонку ПОСЛЕ колонки 'image_url' для порядка
            $table->string('interactive_image_path')->nullable()->after('image_url');
        });
    }

    public function down()
    {
        Schema::table('components', function (Blueprint $table) {
            $table->dropColumn('interactive_image_path');
        });
    }
}