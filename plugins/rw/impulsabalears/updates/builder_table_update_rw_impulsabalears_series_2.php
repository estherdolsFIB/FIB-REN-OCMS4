<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsSeries2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
            $table->string('number')->nullable();
            $table->foreign('initiative_id')
                ->references('id')
                ->on('rw_impulsabalears_strategic_initiatives')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('intervention_id')->nullable()->unsigned();
            $table->foreign('intervention_id')
                ->references('id')
                ->on('rw_impulsabalears_interventions')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->date('year')->nullable();
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_series', function($table)
        {
            $table->dropForeign('rw_impulsabalears_series_initiative_id_foreign');
            $table->dropForeign('rw_impulsabalears_series_intervention_id_foreign');
            $table->dropColumn('number');
            $table->dropColumn('intervention_id');
            $table->dropColumn('year');
        });
    }
}
