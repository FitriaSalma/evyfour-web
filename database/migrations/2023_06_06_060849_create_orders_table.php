<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('type_id');
            $table->foreignId('service_id');
            $table->foreignId('team_id')->nullable()->default(0);
            $table->string('name');
            $table->string('contact');
            $table->string('title')->nullable();
            $table->json('typeService')->nullable();
            $table->integer('price')->nullable();
            $table->text('description');
            $table->boolean('clear')->default(false);
            $table->boolean('confirmed')->default(false);
            // $table->string('responsible')->nullable();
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
        Schema::dropIfExists('orders');
    }
}
