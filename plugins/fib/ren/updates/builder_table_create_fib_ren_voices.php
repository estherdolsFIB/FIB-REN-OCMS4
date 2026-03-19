<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenVoices extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_voices', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('voice', 191);
            $table->string('title', 191);
            $table->integer('company_id');
            $table->string('url_video', 191);
            $table->string('quote', 191);
            $table->text('intro_voice');
            $table->text('intro_questions');
            $table->string('slug', 191);
            $table->boolean('top3');
            $table->boolean('is_soon');
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->string('position', 191)->nullable();
            $table->string('read_time', 191)->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_voices');
    }
}
