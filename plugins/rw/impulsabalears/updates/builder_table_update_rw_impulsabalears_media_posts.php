<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMediaPosts extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_media_posts', function($table)
        {
            $table->text('link')->nullable(false)->unsigned(false)->default(null)->change();
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_media_posts', function($table)
        {
            $table->string('link', 191)->nullable(false)->unsigned(false)->default(null)->change();
        });
    }
}
