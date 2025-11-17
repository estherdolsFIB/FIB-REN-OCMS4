<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsPublications extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_publications', function($table)
        {
            $table->text('copy')->nullable()->after('definition');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_publications', function($table)
        {
            $table->dropColumn('copy');
        });
    }
}
