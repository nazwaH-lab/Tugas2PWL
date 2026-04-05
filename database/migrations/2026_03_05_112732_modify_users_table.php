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
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('id','npm');
            $table->string('npm')->change();
            $table->renameColumn('name','username');
            $table->string('first_name',64)->after('username');
            $table->string('last_name',64)->after('first_name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            table->renameColumn('id','npm');
            $table->renameColumn('name','username');
            $table->string('first_name',64)->after('username');
            $table->string('last_name',64)->after('first_name');
            $table->unsignedBigInteger('id')->change();
        });
    }
};
