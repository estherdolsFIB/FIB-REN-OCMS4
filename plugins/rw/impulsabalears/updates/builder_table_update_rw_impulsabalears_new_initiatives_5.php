<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsNewInitiatives5 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->string('color', 80)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->string('color', 10)->change();
        });
    }
}
