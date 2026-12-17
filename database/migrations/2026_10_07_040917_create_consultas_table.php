<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pet_id')->constrained('pets')->restrictOnDelete();
            $table->foreignId('veterinario_id')->constrained('veterinarios')->restrictOnDelete();
            $table->foreignId('doenca_id')->nullable()->constrained('doencas')->nullOnDelete();
            $table->dateTime('data_hora');
            $table->text('motivo');
            $table->text('diagnostico')->nullable();
            $table->decimal('valor', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('consultas');
    }
};
