<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsIcgRadarcharts extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_icg_radarcharts', function($table)
        {
            $table->renameColumn('order', 'order_radar');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_icg_radarcharts', function($table)
        {
            $table->renameColumn('order_radar', 'order');
        });
    }
}
