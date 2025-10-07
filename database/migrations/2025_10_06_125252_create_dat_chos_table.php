<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
{
    Schema::create('datcho', function (Blueprint $table) {
        $table->id();
        $table->date('ngaydat');
        $table->time('timebatdau');
        $table->time('timeketthuc');
        $table->string('trangthai')->default('dang cho');
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('tram_sac_id')->constrained('tram_sacs')->onDelete('cascade');
        $table->foreignId('cong_sac_id')->constrained('cong_sacs')->onDelete('cascade');
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('datcho');
    }
};
