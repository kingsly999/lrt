<?


define("HOST","103.21.58.60");
define("MYSQL_USER", "lrtlogis_billing");
define("PASSWORD", "Bill@1357");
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