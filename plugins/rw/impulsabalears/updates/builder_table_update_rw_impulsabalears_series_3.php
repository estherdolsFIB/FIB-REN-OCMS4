<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsSeries3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
            $table->text('organizers')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
            $table->dropColumn('organizers');
        });
    }
}
