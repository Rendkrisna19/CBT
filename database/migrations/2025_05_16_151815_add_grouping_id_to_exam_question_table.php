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
        Schema::table('exam_question', function (Blueprint $table) {
            $table->unsignedBigInteger('grouping_id')->after('question_id'); // posisi kolom setelah question_id
        });
    }

    public function down()
    {
        Schema::table('exam_question', function (Blueprint $table) {
            $table->dropColumn('grouping_id');
        });
    }
};
