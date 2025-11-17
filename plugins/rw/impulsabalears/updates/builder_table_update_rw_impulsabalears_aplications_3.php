<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplications3 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->text('iframe')->nullable()->after('comment');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplications', function($table)
        {
            $table->dropColumn('iframe');
        });
    }
}
