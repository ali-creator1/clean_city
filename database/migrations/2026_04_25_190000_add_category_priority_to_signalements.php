<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->string('categorie')->default('autre')->after('statut');
            $table->string('priorite')->default('normale')->after('categorie');
        });

        // Normalize existing statut values: 'termine' -> 'terminé'
        DB::table('signalements')
            ->where('statut', 'termine')
            ->update(['statut' => 'terminé']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('signalements', function (Blueprint $table) {
            $table->dropColumn(['categorie', 'priorite']);
        });
    }
};
