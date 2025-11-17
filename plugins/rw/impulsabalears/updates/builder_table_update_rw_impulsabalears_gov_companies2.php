<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsGovCompanies2 extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_gov_companies', function ($table)
        {
            $table->foreign('company_id')
                ->references('id')
                ->on('rw_impulsabalears_impulse_company')
                ->onDelete('set null')
                ->onUpdate('cascade');
            $table->foreign('role_id')
                ->references('id')
                ->on('rw_impulsabalears_roles')
                ->onDelete('set null')
                ->onUpdate('cascade');
        });
    }

    public function down()
    {
        Schema::table('rw_impulsabalears_gov_companies', function ($table)
        {
            $table->dropForeign('rw_impulsabalears_gov_companies_company_id_foreign');
            $table->dropForeign('rw_impulsabalears_gov_companies_role_id_foreign');
        });
    }
}