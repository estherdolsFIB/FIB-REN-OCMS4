<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsNewInitiatives4 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->string('description', 400)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_new_initiatives', function($table)
        {
            $table->string('description', 200)->change();
        });
    }
}
