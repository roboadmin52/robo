<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('form_fields', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_field_id')->nullable();
            $table->string('parent_field_value')->nullable();

            $table->foreign('parent_field_id')->references('id')->on('form_fields')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('form_fields', function (Blueprint $table) {
            $table->dropForeign(['parent_field_id']);
            $table->dropColumn(['parent_field_id', 'parent_field_value']);
        });
    }
};
