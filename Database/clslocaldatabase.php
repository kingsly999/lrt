<?

define("HOST","192.168.43.32");
define("MYSQL_USER", "root");
define("PASSWORD", "");
define("MYSQL_DB","lrtlogis_billing");


class database
{
function database()
{
mysql_connect(HOST,MYSQL_USER,PASSWORD)or die(mysql_error());
mysql_select_db(MYSQL_DB) or die(mysql_error());
}
}
?>