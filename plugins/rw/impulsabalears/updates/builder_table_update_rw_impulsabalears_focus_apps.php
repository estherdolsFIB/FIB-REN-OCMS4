<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsFocusApps extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_focus_apps', function($table)
        {
            $table->string('component')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_focus_apps', function($table)
        {
            $table->dropColumn('component');
        });
    }
}
