<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsInitQns extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_init_qns', function($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('initiative_id')->unsigned();
            $table->foreign('initiative_id')
                ->references('id')
                ->on('rw_impulsabalears_strategic_initiatives')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('question_id')->unsigned();
            $table->foreign('question_id')
                ->references('id')
                ->on('rw_impulsabalears_questions')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->primary(['initiative_id','question_id']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_init_qns', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_init_qns_initiative_id_foreign');
            $table->dropForeign('rw_impulsabalears_init_qns_question_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_init_qns');
    }
}