<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenAxisCases extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_axis_cases', function($table)
        {
            $table->integer('case_id');
            $table->integer('axis_id');
            $table->primary(['case_id','axis_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_axis_cases');
    }
}
