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
        Schema::table('destinations', function (Blueprint $table) {
            $table->text('overview')->nullable()->after('description');
            $table->text('things')->nullable()->after('overview');
            $table->text('get_there')->nullable()->after('things');
            $table->text('stay')->nullable()->after('get_there');
            $table->text('best_time')->nullable()->after('stay');
            $table->text('activities')->nullable()->after('best_time');
            $table->text('highlights')->nullable()->after('activities');
            $table->string('location')->nullable()->after('highlights');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('destinations', function (Blueprint $table) {
            $table->dropColumn(['overview','things','get_there','stay','best_time','activities','highlights','location']);
        });
    }
};
