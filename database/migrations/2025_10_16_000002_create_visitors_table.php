<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('visitors')) {
            Schema::create('visitors', function (Blueprint $table) {
                $table->id();
                $table->string('first_name');
                $table->string('other_names');
                $table->string('phone');
                $table->string('address');
                $table->string('visited_first_name');
                $table->string('visited_other_names');
                $table->string('visited_room_number');
                $table->boolean('verified')->default(false);
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('visitors');
    }
};
