<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComponentsTable extends Migration
{
    public function up()
    {
        Schema::create('components', function (Blueprint $table) {
            $table->id();
            $table->string('name', 512);
            $table->unsignedInteger('price')->default(0);
            $table->string('dns_link', 1024)->nullable();
            $table->string('image_url', 1024)->nullable(); // Добавим поле для картинки с DNS
            
            // Связь с таблицей categories
            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->onDelete('cascade'); // Если удаляем категорию, удаляются и ее компоненты

            // Связь с таблицей manufacturers
            $table->foreignId('manufacturer_id')
                  ->constrained('manufacturers')
                  ->onDelete('cascade');

            // Поле для хранения всех характеристик в формате JSON
            $table->json('specifications')->nullable();
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('components');
    }
}