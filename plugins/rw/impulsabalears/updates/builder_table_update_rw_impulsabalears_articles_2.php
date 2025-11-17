<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsArticles2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_articles', function($table)
        {
            $table->boolean('is_ren')->nullable();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_articles', function($table)
        {
            $table->dropColumn('is_ren');
        });
    }
}
