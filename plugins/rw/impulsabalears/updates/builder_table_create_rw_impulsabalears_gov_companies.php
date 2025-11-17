<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableCreateRwImpulsabalearsGovCompanies extends Migration
{
    public function up()
    {
        Schema::create('rw_impulsabalears_gov_companies', function($table)
        {
            $table->engine = 'InnoDB';
            $table->increments('id')->unsigned();
            $table->integer('company_id')->unsigned();
            $table->foreign('company_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('governance_id')->unsigned();
            $table->foreign('governance_id')
                ->references('id')
                ->on('rw_impulsabalears_governances')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->integer('role_id')->unsigned();
            $table->foreign('role_id')
                ->references('id')
                ->on('rw_impulsabalears_roles')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->string('position');
            $table->integer('sort_order')->default(0);
            $table->unique(['company_id', 'governance_id']);
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_gov_companies', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_gov_companies_company_id_foreign');
            $table->dropForeign('rw_impulsabalears_gov_companies_governance_id_foreign');
            $table->dropForeign('rw_impulsabalears_gov_companies_role_id_foreign');
            $table->dropUnique('rw_impulsabalears_gov_companies_company_id_governance_id_unique');
        });
        Schema::dropIfExists('rw_impulsabalears_gov_companies');
    }
}