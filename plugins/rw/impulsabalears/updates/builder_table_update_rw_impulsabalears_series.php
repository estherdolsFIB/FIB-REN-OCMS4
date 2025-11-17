<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsSeries extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
            $table->integer('dynamic_id')->nullable()->unsigned();
            $table->foreign('dynamic_id')
                    ->references('id')
                    ->on('rw_impulsabalears_dynamics')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->integer('initiative_id')->nullable()->unsigned();
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
//            $table->dropForeign('rw_impulsabalears_series_dynamic_id_foreign');

            $table->dropColumn('dynamic_id');
        });
    }
}
