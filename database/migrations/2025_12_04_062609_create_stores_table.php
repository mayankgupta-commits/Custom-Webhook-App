<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('stores', function (Blueprint $table) {
        $table->id();
        $table->string('domain')->unique();
        $table->text('access_token');
        $table->string('name')->nullable();
        $table->string('email')->nullable();
        $table->string('owner')->nullable();
        $table->string('currency')->nullable();
        $table->string('shopify_plan')->nullable();
        $table->string('country')->nullable();
        $table->string('timezone')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
