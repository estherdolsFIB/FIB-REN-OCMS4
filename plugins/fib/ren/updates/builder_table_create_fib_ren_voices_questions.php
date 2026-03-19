<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenVoicesQuestions extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_voices_questions', function($table)
        {
            $table->increments('id')->unsigned();
            $table->integer('voice_id');
            $table->string('question', 191);
            $table->text('response');
            $table->integer('number');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->boolean('id_download');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_voices_questions');
    }
}
