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
    Schema::table('users', function (Blueprint $table) {
        $table->string('prenom')->nullable();
        $table->string('npi')->nullable();
        $table->string('role')->default('user'); // admin ou user
        $table->unsignedBigInteger('auto_ecole_id')->nullable();

        $table->foreign('auto_ecole_id')
              ->references('id')
              ->on('auto_ecoles')
              ->onDelete('set null');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropForeign(['auto_ecole_id']);
        $table->dropColumn(['prenom', 'npi', 'role', 'auto_ecole_id']);
    });
}

};
