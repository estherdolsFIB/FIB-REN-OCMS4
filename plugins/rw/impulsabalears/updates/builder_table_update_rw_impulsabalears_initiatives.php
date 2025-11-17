<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsInitiatives extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_initiatives', function ($table)
        {
            $table->integer('initiative_id')->nullable()->unsigned();
            $table->foreign('initiative_id')
                ->references('id')
                ->on('rw_impulsabalears_strategic_initiatives')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_initiatives', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_initiatives_initiative_id_foreign');
            $table->dropColumn('initiative_id');
        });
    }
}