<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTalentDemands extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_talent_demands', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('desc');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_talent_demands');
    }
}
