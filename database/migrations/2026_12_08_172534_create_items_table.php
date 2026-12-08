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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('catagory_id')->unsigned();
            $table->string('title', 'max:50');
            $table->text('description');
            $table->double('price');
            $table->integer('quantity')->default(0);
            $table->string('sku', 'max:12');
            $table->string('picture');
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['title, sku']);
            $table->foreign('catagory_id')->references('id')
                ->on('catagories')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
