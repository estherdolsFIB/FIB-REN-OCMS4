<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenApaCases extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_apa_cases', function($table)
        {
            $table->integer('case_id');
            $table->integer('apa_id');
            $table->primary(['case_id','apa_id']);
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_apa_cases');
    }
}
