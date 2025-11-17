<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsGovcompMembers extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_govcomp_members', function ($table)
        {
            $table->engine = 'InnoDB';
            $table->integer('gcompany_id')->unsigned();
            $table->foreign('gcompany_id')
                    ->references('id')
                    ->on('rw_impulsabalears_gov_companies')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->integer('member_id')->unsigned();
            $table->foreign('member_id')
                    ->references('id')
                    ->on('rw_impulsabalears_members')
                    ->onDelete('cascade')
                    ->onUpdate('cascade');
            $table->primary(['gcompany_id','member_id']);
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_govcomp_members', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_govcomp_members_gcompany_id_foreign');
            $table->dropForeign('rw_impulsabalears_govcomp_members_member_id_foreign');
        });
        Schema::dropIfExists('rw_impulsabalears_govcomp_members');
    }
}