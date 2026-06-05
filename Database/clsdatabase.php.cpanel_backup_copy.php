<?

define("HOST","localhost");
define("MYSQL_USER", "sasthamo_root");
define("PASSWORD", "sasthamo_root123");
define("MYSQL_DB","sasthamotors_lorry_new");


class database
{
function database()
{
mysql_connect(HOST,MYSQL_USER,PASSWORD)or die(mysql_error());
mysql_select_db(MYSQL_DB) or die(mysql_error());
}
}
?>
