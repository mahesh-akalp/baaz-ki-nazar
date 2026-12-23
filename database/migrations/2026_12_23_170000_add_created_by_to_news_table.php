<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Who created the article. Empty for older articles, so only staff who see all news can open those.
        Schema::table('news', function (Blueprint $table) {
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
        });

        // "Edit News" now means editing everyone's news. Reporters work only on their own.
        [$role, $permission] = $this->reporterAndEditNews();
        if ($role && $permission) {
            DB::table('role_permissions')->where(['role_id' => $role, 'permission_id' => $permission])->delete();
        }
    }

    public function down(): void
    {
        [$role, $permission] = $this->reporterAndEditNews();
        if ($role && $permission) {
            DB::table('role_permissions')->insertOrIgnore(['role_id' => $role, 'permission_id' => $permission]);
        }

        Schema::table('news', function (Blueprint $table) {
            $table->dropConstrainedForeignId('created_by');
        });
    }

    private function reporterAndEditNews(): array
    {
        return [
            DB::table('roles')->where('slug', 'reporter')->value('id'),
            DB::table('permissions')->where('slug', 'edit_news')->value('id'),
        ];
    }
};
