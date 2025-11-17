<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsEspecializacionEspDetailsIslands extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_especializacion_esp_details_islands', function($table)
        {
            $table->renameColumn('id_sectors_balears', 'id_sectors_balear');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_especializacion_esp_details_islands', function($table)
        {
            $table->renameColumn('id_sectors_balear', 'id_sectors_balears');
        });
    }
}
