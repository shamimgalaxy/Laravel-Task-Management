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
    Schema::table('tasks', function (Blueprint $table) {
        $table->unsignedBigInteger('candidate_id')->nullable()->after('id');
        $table->foreign('candidate_id')->references('id')->on('candidates')->onDelete('cascade');
    });
}

public function down()
{
    Schema::table('tasks', function (Blueprint $table) {
        $table->dropForeign(['candidate_id']);
        $table->dropColumn('candidate_id');
    });
}
};
