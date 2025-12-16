<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiativesVerticals3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->renameColumn('order', 'sort_order');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives_verticals', function($table)
        {
            $table->renameColumn('sort_order', 'order');
        });
    }
}
