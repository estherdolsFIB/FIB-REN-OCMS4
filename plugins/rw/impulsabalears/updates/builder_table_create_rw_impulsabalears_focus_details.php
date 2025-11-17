<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsFocusDetails extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_focus_details', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('territory_id');
            $table->integer('ecosystem_id')->nullable();
            $table->integer('activity_id')->nullable();
            $table->decimal('vab', 30, 20)->nullable();
            $table->decimal('ocup', 30, 20)->nullable();
            $table->integer('num_activities')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_focus_details');
    }
}
