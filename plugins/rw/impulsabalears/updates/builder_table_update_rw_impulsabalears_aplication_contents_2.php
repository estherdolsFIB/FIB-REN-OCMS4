<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplicationContents2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->integer('category_id')->nullable()->unsigned();
            $table->foreign('category_id')
                    ->references('id')
                    ->on('rw_impulsabalears_app_content_categories')
                    ->onUpdate('cascade')
                    ->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplication_contents', function($table)
        {
            $table->dropForeign('rw_impulsabalears_aplication_contents_category_id_foreign');
            $table->dropColumn('category_id');
        });
    }
}
