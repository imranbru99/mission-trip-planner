<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_trips', function (Blueprint $table) {
            $table->id();
            $table->string('team_name');
            $table->string('city_sent');
            $table->date('departs_on')->nullable();
            $table->decimal('funds_open', 12, 2)->default(0);
            $table->unsignedInteger('team_size')->default(0);
            $table->boolean('cleared')->default(false);
            $table->text('briefing')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_trips');
    }
};
