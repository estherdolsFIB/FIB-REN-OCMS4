<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalears extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('name', 50);
            $table->string('description', 191);
            $table->integer('ratiogroups_id');
            $table->string('definition', 191);
            $table->integer('sub_id')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_');
    }
}
