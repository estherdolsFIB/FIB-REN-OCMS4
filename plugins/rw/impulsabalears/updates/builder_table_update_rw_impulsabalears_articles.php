<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsArticles extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_articles', function($table)
        {
            $table->text('subtitle')->nullable()->change();
            $table->string('lang_id')->nullable();
            $table->string('slug')->nullable();
            $table->index(['slug']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_articles', function($table)
        {
            $table->text('subtitle')->nullable(false)->change();
            $table->dropIndex('rw_impulsabalears_articles_slug_index');
            $table->dropColumn('slug');
            $table->dropColumn('lang_id');
        });
    }
}