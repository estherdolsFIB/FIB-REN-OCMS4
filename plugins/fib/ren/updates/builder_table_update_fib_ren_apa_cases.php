<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateFibRenApaCases extends Migration
{
    public function up()
    {
        Schema::table('fib_ren_apa_cases', function($table)
        {
            $table->integer('pivot_sort_order')->nullable()->default(0);
        });
    }
    
    public function down()
    {
        Schema::table('fib_ren_apa_cases', function($table)
        {
            $table->dropColumn('pivot_sort_order');
        });
    }
}
