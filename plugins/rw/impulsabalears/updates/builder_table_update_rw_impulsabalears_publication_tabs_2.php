<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsPublicationTabs2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_publication_tabs', function($table)
        {
            $table->boolean('is_read_more')->default(1);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_publication_tabs', function($table)
        {
            $table->dropColumn('is_read_more');
        });
    }
}
