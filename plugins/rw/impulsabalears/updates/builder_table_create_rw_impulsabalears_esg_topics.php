<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEsgTopics extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_esg_topics', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('dimension');
            $table->string('dimension_desc');
            $table->integer('topic_code');
            $table->string('topic_title');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_esg_topics');
    }
}
