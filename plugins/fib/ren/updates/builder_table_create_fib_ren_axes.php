<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenAxes extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_axes', function($table)
        {
            $table->increments('id')->unsigned();
            $table->text('description');
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_axes');
    }
}
