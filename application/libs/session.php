<?php
 /*session_set_save_handler(
          array("Session", "_open"),
          array("Session", "_close"),
          array("Session", "_read"),
          array("Session", "_write"),
          array("Session", "_destroy"),
          array("Session", "_gc")
        );*/
class Session
{
    public static function init()
    {
     
	  if (session_id() == '') {
			session_start();
        }
    }
	
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }
	
    public static function get($key)
    {
        if (isset($_SESSION[$key])) {
            return $_SESSION[$key];
        }		
    }
	
    public static function destroy()
    {
        unset($_SESSION);
		session_destroy();
    }
	
	public static function delete($key)
    {
        if(isset($_SESSION[$key])){
			unset($_SESSION[$key]);
		}
    }
	
	public function deleteCookie()
    {
        setcookie('rememberme', false, time() - (3600 * 3650), '/', COOKIE_DOMAIN);
    }
	
	public static function _open(){return true;}
	public static function _close(){return true;}
	public static function _read($id)
	{
		$db = new Database();
		$sql = "SELECT data FROM sessions WHERE id = :id";
		$query = $db->prepare($sql);
		$query->execute(array(':id'=>$id));
		
		if($query->rowCount()==1) return $query->fetch()->data;		
		return '';
	}

	public static function _write($id, $data)
	{   
		$max = 1*60*60;
		Session::_gc($max);
		$access = time();
		
		$db = new Database();
		
		$sql = "REPLACE INTO sessions SET id = :id, access = :access, data = :data";
		$query = $db->prepare($sql);
		$query->execute(array(':id'=>$id, ':access'=>$access, ':data'=>$data));	
		if($query->rowCount()>=1) return true;		
		return false;	
	}

	public static function _destroy($id)
	{
		$db = new Database();
		$sql = "DELETE FROM sessions WHERE id = :id";
		$query = $db->prepare($sql);
		$query->execute(array(':id'=>$id));
		if($query->rowCount()>=1) return true;		
		return false;	
	}

	public static function _gc($max)
	{
		$old = time() - $max;		
		$db = new Database();
		$sql = "DELETE FROM sessions WHERE access < :old";
		$query = $db->prepare($sql);
		$query->execute(array(':old'=>$old));
		if($query->rowCount()>=1) return true;		
		return false;	
	}
}
