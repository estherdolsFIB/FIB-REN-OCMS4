<?php namespace Rw\Impulsabalears\Updates;

use Schema;
use October\Rain\Database\Updates\Migration;

class BuilderTableUpdateRwImpulsabalearsEspecializacionEspDetailsMunicipalities extends Migration
{
    public function up()
    {
        Schema::table('rw_impulsabalears_especializacion_esp_details_municipalities', function($table)
        {
            $table->renameColumn('id_sector_balear', 'id_sectors_balear');
        });
    }
    
    public function down()
    {
        Schema::table('rw_impulsabalears_especializacion_esp_details_municipalities', function($table)
        {
            $table->renameColumn('id_sectors_balear', 'id_sector_balear');
        });
    }
}
