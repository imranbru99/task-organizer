<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('binned_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task');
            $table->string('bin_name');
            $table->boolean('pinned')->default(false);
            $table->text('bin_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('binned_tasks');
    }
};
