<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEsgSubtopics extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_esg_subtopics', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('topic_id');
            $table->string('subtopic_code');
            $table->string('subtopic_title');
            $table->text('subtopic_desc');
            $table->text('balears_text');
            $table->string('font');
            $table->string('ods');
            $table->string('csrd')->nullable();
            $table->string('gri')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_esg_subtopics');
    }
}
