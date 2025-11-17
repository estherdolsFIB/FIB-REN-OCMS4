<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsGovMembers extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_gov_members', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('member_id')->unsigned();
            $table->foreign('member_id')
                ->references('id')
                ->on('rw_impulsabalears_members')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('governance_id')->unsigned();
            $table->foreign('governance_id')
                ->references('id')
                ->on('rw_impulsabalears_governances')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->primary(['member_id','governance_id']);
        });
    }

    public function down()
    {
         Schema::table('rw_impulsabalears_gov_members', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_gov_members_member_id_foreign');
            $table->dropForeign('rw_impulsabalears_gov_members_governance_id_foreign');
        }); 
        Schema::dropIfExists('rw_impulsabalears_gov_members');
    }
}