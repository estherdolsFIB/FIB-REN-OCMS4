<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateFibRenCompanies extends Migration
{
    public function up()
    {
        Schema::table('fib_ren_companies', function($table)
        {
            $table->dropColumn('description');
        });
    }
    
    public function down()
    {
        Schema::table('fib_ren_companies', function($table)
        {
            $table->text('description')->nullable();
        });
    }
}
