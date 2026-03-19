<?php namespace fib\Ren\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateFibRenCompanies extends Migration
{
    public function up()
    {
        Schema::create('fib_ren_companies', function($table)
        {
            $table->increments('id')->unsigned();
            $table->string('name', 191);
            $table->text('description')->nullable();
        });
    }
    
    public function down()
    {
        Schema::dropIfExists('fib_ren_companies');
    }
}
