<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;



class CreateBlogsTable extends Migration
{
    public function up()
    {
        Schema::create('blogs', function (Blueprint $table) {

            $table->increments('id');

            $table->string('title');

            $table->integer('user_id');

            $table->string('short_description')->nullable();

            $table->longText('full_description')->nullable();

            $table->string('blog_image')->nullable();
            
            $table->timestamps();

            $table->string('status')->default("published");

            $table->string('category');

            $table->softDeletes();
        });
    }
}
