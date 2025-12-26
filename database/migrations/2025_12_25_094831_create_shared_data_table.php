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
   
    public function up()
{
    Schema::create('shared_data', function (Blueprint $table) {
          
        $table->id();
        $table->string('share_code', 6)->index();
        $table->longText('files')->nullable();
        $table->longText('text_data')->nullable();
        $table->timestamp('expires_at');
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
        Schema::table('shared_data', function (Blueprint $table) {
        $table->string('file_path')->nullable();
        $table->dropColumn('files');
        });
    }
};
