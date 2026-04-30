<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('companies', 'user_id')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id')->constrained('users')->nullOnDelete();
            });
        }

        if (! Schema::hasTable('users') || ! Schema::hasTable('companies')) {
            return;
        }

        if (! Schema::hasColumns('users', ['id', 'name', 'role']) || ! Schema::hasColumns('companies', ['id', 'nom', 'user_id'])) {
            return;
        }

        $companyUsers = DB::table('users')
            ->where('role', 'company')
            ->pluck('id', 'name');

        DB::table('companies')
            ->whereNull('user_id')
            ->orderBy('id')
            ->get()
            ->each(function ($company) use ($companyUsers) {
                $userId = $companyUsers[$company->nom] ?? null;

                if ($userId) {
                    DB::table('companies')
                        ->where('id', $company->id)
                        ->update(['user_id' => $userId]);
                }
            });
    }

    public function down(): void
    {
        if (Schema::hasColumn('companies', 'user_id')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};