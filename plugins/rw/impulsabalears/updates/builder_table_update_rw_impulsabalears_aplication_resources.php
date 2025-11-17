<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsAplicationResources extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_aplication_resources', function($table)
        {
            $table->integer('focus_id')->nullable()->unsigned();
            $table->foreign('focus_id')
                ->references('id')
                ->on('rw_impulsabalears_focus_apps')
                ->onUpdate('cascade')
                ->onDelete('cascade');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_aplication_resources', function($table)
        {
            $table->dropForeign('rw_impulsabalears_aplication_resources_focus_id_foreign');
            $table->dropColumn('focus_id');
        });
    }
}
