<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsGovCompanies extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_gov_companies', function ($table)
        {
            
            $table->dropForeign('rw_impulsabalears_gov_companies_company_id_foreign');
            $table->dropForeign('rw_impulsabalears_gov_companies_role_id_foreign');
            /*
            $table->dropUnique('rw_impulsabalears_gov_companies_company_id_governance_id_unique');
            $table->dropIndex('rw_impulsabalears_gov_companies_governance_id_foreign');
            $table->dropIndex('rw_impulsabalears_gov_companies_role_id_foreign');
            */
            $table->integer('company_id', false, true)->nullable()->change();
            $table->integer('role_id', false, true)->nullable()->change();
            
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_gov_companies', function ($table)
        {
            $table->integer('company_id', false, true)->nullable(false)->change();
            $table->integer('role_id', false, true)->nullable(false)->change();
            $table->foreign('company_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('cascade')
                ->onUpdate('cascade');
            $table->foreign('role_id')
                ->references('id')
                ->on('rw_impulsabalears_roles')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }
}