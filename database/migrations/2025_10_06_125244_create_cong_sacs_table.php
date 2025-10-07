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
    Schema::create('congsac', function (Blueprint $table) {
        $table->id();
        $table->string('tencong');
        $table->string('loaicong');
        $table->integer('congsuat');
        $table->string('trangthai')->default('san sang');
        $table->foreignId('tram_sac_id')->constrained('tram_sacs')->onDelete('cascade');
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
        Schema::dropIfExists('congsac');
    }
};
