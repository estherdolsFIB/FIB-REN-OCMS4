<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsRenVoicesQuestions extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_ren_voices_questions', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('voice_id');
            $table->string('question');
            $table->text('response');
            $table->integer('number');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_ren_voices_questions');
    }
}
