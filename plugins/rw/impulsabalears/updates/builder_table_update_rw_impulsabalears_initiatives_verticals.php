<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesVerticals extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->integer('order')->nullable()->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->integer('order')->nullable(false)->change();
        });
    }
}
