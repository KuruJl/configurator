<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssemblyComponentTable extends Migration
{
    public function up()
    {
        Schema::create('assembly_component', function (Blueprint $table) {
            $table->id();
            // Связь со сборкой
            $table->foreignId('assembly_id')
                  ->constrained('assemblies')
                  ->onDelete('cascade');

            // Связь с компонентом
            $table->foreignId('component_id')
                  ->constrained('components')
                  ->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('assembly_component');
    }
}