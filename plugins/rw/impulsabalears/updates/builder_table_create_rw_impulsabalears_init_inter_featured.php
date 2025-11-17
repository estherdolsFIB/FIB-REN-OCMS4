<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInitInterFeatured extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_init_inter_featured', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('init_id')->unsigned();
            $table->foreign('init_id')
                ->references('id')
                ->on('rw_impulsabalears_strategic_initiatives')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('interv_id')->unsigned();
            $table->foreign('interv_id')
                ->references('id')
                ->on('rw_impulsabalears_interventions')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->primary(['init_id','interv_id']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_init_inter_featured', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_init_inter_featured_init_id_foreign');
            $table->dropForeign('rw_impulsabalears_init_inter_featured_interv_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_init_inter_featured');
    }
}