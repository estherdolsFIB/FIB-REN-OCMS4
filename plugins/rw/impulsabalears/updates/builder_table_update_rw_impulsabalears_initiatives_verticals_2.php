<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesVerticals2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->string('description', 200)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->string('description', 80)->change();
        });
    }
}
