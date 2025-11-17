<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInterQns extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_inter_qns', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('intervention_id')->unsigned();
            $table->foreign('intervention_id')
                    ->references('id')
                    ->on('rw_impulsabalears_interventions')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->integer('question_id')->unsigned();
            $table->foreign('question_id')
                    ->references('id')
                    ->on('rw_impulsabalears_questions')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->primary(['intervention_id','question_id']);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_inter_qns', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_inter_qns_intervention_id_foreign');
            $table->dropForeign('rw_impulsabalears_inter_qns_question_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_inter_qns');
    }
}