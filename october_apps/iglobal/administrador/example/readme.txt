1. Copy example folder into your host.

2. Create mysqlicrud database with your tool and run example/example.sql file.

3. Open example/source/mysqlicrud/MysqliCrudConfig.php and change your config mysql database server.
<?php
class MysqliCrudConfig {
	public static $mysqliHost = 'localhost';
	public static $mysqliUserName = 'root';
	public static $mysqliPassword = '';
	public static $mysqliDatabase = 'mysqlicrud';

	public static $mysqlCharset = 'utf8';
	
	public static $sqlDebug = false;

	public static $actionKey = 'action';
	public static $pageKey = 'page';

	public static $language = 'en';
}

4. Browser url bellow to run example
	+ http://your_domain.com/example/example_01.php
	+ http://your_domain.com/example/example_02.php
	+ http://your_domain.com/example/example_02_change_theme.php