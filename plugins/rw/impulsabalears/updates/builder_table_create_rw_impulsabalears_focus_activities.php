<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsFocusActivities extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_focus_activities', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->string('description', 200);
            $table->integer('is_horizontal');
            $table->string('sector', 10);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('rw_impulsabalears_focus_activities');
    }
}
