<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsEsgIndicators extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_esg_indicators', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('subtopic_id');
            $table->string('ind_code');
            $table->string('ind_title');
            $table->text('ind_desc');
            $table->string('units');
            $table->string('csrd')->nullable();
            $table->string('gri')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_esg_indicators');
    }
}
