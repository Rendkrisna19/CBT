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
            // Hapus foreign key constraint terlebih dahulu
            $table->dropForeign(['exam_id']);
            // Hapus kolom exam_id
            $table->dropColumn('exam_id');
        });
    }

    public function down()
    {
        Schema::table('exam_question', function (Blueprint $table) {
            // Tambahkan kembali kolom exam_id dan foreign key constraint
            $table->foreignId('exam_id')->constrained()->onDelete('cascade');
        });
    }
};
