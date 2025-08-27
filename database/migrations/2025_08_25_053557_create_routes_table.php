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
    Schema::create('routes', function (Blueprint $table) {
        $table->id();
        $table->string('from');
        $table->string('destination');
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('routes');
}

};
