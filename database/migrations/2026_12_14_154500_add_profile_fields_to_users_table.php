<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $addNoHp = ! Schema::hasColumn('users', 'no_hp');
        $addRole = ! Schema::hasColumn('users', 'role');

        if ($addNoHp || $addRole) {
            Schema::table('users', function (Blueprint $table) use ($addNoHp, $addRole) {
                if ($addNoHp) {
                    $table->string('no_hp')->nullable();
                }

                if ($addRole) {
                    $table->enum('role', ['admin', 'user'])->default('user');
                }
            });
        }
    }

    public function down(): void
    {
        $dropNoHp = Schema::hasColumn('users', 'no_hp');
        $dropRole = Schema::hasColumn('users', 'role');

        if ($dropNoHp || $dropRole) {
            Schema::table('users', function (Blueprint $table) use ($dropNoHp, $dropRole) {
                $columns = [];

                if ($dropNoHp) {
                    $columns[] = 'no_hp';
                }

                if ($dropRole) {
                    $columns[] = 'role';
                }

                $table->dropColumn($columns);
            });
        }
    }
};
