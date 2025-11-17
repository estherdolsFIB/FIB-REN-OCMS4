<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsTalentSankeys extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_talent_sankeys', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('level');
            $table->integer('profile');
            $table->string('profile_name', 250);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_talent_sankeys');
    }
}
