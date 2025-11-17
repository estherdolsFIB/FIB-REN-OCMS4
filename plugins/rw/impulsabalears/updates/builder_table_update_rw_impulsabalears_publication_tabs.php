<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsPublicationTabs extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_publication_tabs', function($table)
        {
            $table->string('anchor')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_publication_tabs', function($table)
        {
            $table->dropColumn('anchor');
        });
    }
}
