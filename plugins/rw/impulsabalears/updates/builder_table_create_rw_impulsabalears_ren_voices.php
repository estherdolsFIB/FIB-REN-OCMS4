<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRenVoices extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_ren_voices', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('voice');
            $table->string('title');
            $table->integer('company_id');
            $table->string('url_video');
            $table->string('quote');
            $table->text('intro_voice');
            $table->text('intro_questions');
            $table->string('slug');
            $table->boolean('top3');
            $table->boolean('is_soon');
            $table->integer('sort_order')->default(0);
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_ren_voices');
    }
}
