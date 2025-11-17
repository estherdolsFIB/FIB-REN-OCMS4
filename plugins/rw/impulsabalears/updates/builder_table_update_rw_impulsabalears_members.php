<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsMembers extends Migration
{
    public function up()
    {
        Schema::rename('rw_impulsabalears_governance_members', 'rw_impulsabalears_members');
    }
    
    public function down()
    {
        Schema::rename('rw_impulsabalears_members', 'rw_impulsabalears_governance_members');
    }
}
