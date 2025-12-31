<?php
class Cronjob extends Controller
{
   
    function __construct()
    {
            parent::__construct();			
	}
    
	public function sms()
    {
		$id=0;
		if(isset($_GET['id']) and !empty($_GET['id'])) $id = $_GET['id'];
		if(empty($id))
		{
			$sql = "SELECT 
						 *
					FROM sms
					WHERE timestamp  <= :timestamp
					AND status = :status";
			$query = $this->db->prepare($sql);
			$query->execute(array(':status'=>0,'timestamp'=>time()));
			
		}else{
			$sql = "SELECT 
						 *
					FROM sms
					WHERE id = :id";
			$query = $this->db->prepare($sql);
			$query->execute(array(':id'=>$id));			
		}	
		
		if($query->rowCount()>0)
		{
			$rows = $query->fetchAll();
			
			foreach($rows as $key=>$value)
			{
				
				$text = urldecode($value->description);			
				$mobile = safe($value->mobile);			
				$mobile = mobile($mobile);
				if($mobile != false)
				{
					$url = 'https://mehrafraz.com/fullrest/api/Send';
					$data = array(
						"Smsbody" => $text,
						"Mobiles" => array($mobile),
						"Id" => time(),
						"SenderNumber"=>(!empty(Auth::setting('sms_sender')))?Auth::setting('sms_sender'):null,
						"UserName"=>(!empty(Auth::setting('sms_username')))?Auth::setting('sms_username'):null,
						"Password"=>(!empty(Auth::setting('sms_pass')))?Auth::setting('sms_pass'):null,
						"sms_domain"=>(!empty(Auth::setting('sms_domain')))?Auth::setting('sms_domain'):null
					);
					
					$body = jsonEncode($data);				
					
					$curl = curl_init();
					curl_setopt($curl, CURLOPT_URL, $url);
					curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
					curl_setopt($curl, CURLOPT_TIMEOUT, 30);
					curl_setopt($curl, CURLOPT_HTTPHEADER, array('Content-type: application/json; charset=utf-8'));
					curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
					curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
					$curl_exec = curl_exec($curl);
					curl_close($curl);

					$result = json_decode($curl_exec);				
					
					if (isset($result->Status) && $result->Status == 0)
					{
						$recId = $result->ReturnCodes[0];
						if(!empty($recId))
						{
							$sql = "UPDATE sms SET
										status = :status
										,timestamp = :timestamp
										,params = :params
									WHERE id = :id";
							$query = $this->db->prepare($sql);
							$query->execute(array(
								':id'=>$value->id
								,':status'=>1
								,':timestamp'=>time()
								,':params'=>$curl_exec
							));
						}
					}	
				}			
			}
		}	
	}
	
	public function backup($tables = '*')
	{  
		$h = jdate('H',time(),'','','en');
		if(in_array($h,array('01','02','03','04','05','06','07'))) return;
		/* backup the db OR just a table */
        $data = "";
		//get all of the tables
        if($tables == '*')
        {
            $tables = array();
            $result = $this->db->prepare('SHOW TABLES'); 
            $result->execute();
			while($row = $result->fetch(PDO::FETCH_NUM))
            { 
                $tables[] = $row[0]; 
            }
		}else
        {
            $tables = is_array($tables) ? $tables : explode(',',$tables);
        }
		
		unset($result);
        //cycle through
        foreach($tables as $table)
        {
            $resultcount = $this->db->prepare('SELECT count(*) FROM '.$table);
            $resultcount->execute();
            $num_rows = $resultcount->fetch(PDO::FETCH_NUM);
            $num_rows = $num_rows[0];			
			
			$result = $this->db->prepare('SELECT * FROM '.$table);
            $result->execute();
            /*$data.= 'DROP TABLE '.$table.';';*/

            $result2 = $this->db->prepare('SHOW CREATE TABLE '.$table);    
            $result2->execute();                            
            $row2 = $result2->fetch(PDO::FETCH_NUM);
            $data.= "\n\n".$row2[1].";\n\n";
			
            while($row = $result->fetch(PDO::FETCH_NUM))
            { 
                $colums=count($row);
			    $data.= 'REPLACE INTO '.$table.' VALUES(';
                for($j=0; $j<$colums; $j++) 
                {
                    
					$data.= "'".$row[$j]."'";
					if ($j<($colums-1)) { $data.= ','; }
					
                }
                $data.= ");\n";
            }			
            $data.="\n\n\n";
			
			unset($resultcount);
			unset($result);
			unset($result2);
        }
		
		$data = str_replace('CREATE TABLE','CREATE TABLE IF NOT EXISTS',$data);
		//save filename
		$folder = 'backup';		
        $filename = 'backup_'.jdate('Y_m_d_H_i_s',time()).'.sql';
		$path = "$folder/$filename";
		
		$this->writeUTF8filename($path,$data);
		
		$time = 7*24*60*60;
		$files = glob($folder . '/*.sql');
		foreach($files as $file){
			if(is_file($file)){
				if(time() - filemtime($file) > $time) unlink($file);				 
			}
		}
				
    }
    
    private function writeUTF8filename($filenamename,$content){ 
		/* save as utf8 encoding */
        $f=fopen($filenamename,"w+"); 
        # Now UTF-8 - Add byte order mark 
        fwrite($f, pack("CCC",0xef,0xbb,0xbf)); 
        fwrite($f,$content); 
        fclose($f); 
    } /*end function*/ 	
	
	
	public function city()
	{
		$province = $_REQUEST['province'];
		if(!empty($province))
		{
			$sql = "SELECT * FROM variable WHERE root = :root AND status = :status AND category = :category ORDER BY title ASC";
			$query = $this->db->prepare($sql);
			$query->execute(array(':root'=>$province, ':status'=>1, ':category'=>'city' ));	
		}
		
		echo '<select name="city" class="input-ui pr-2">
			<option value=""></option>';	
			if($query->rowCount() !=0)
			{
				$rows = $query->fetchAll();
				foreach($rows as $row)
				{
					echo '<option value="'.$row->id.'">'.$row->title.'</option>';
				}
			}
		echo '</select>';
	}
	
	function clear()
	{
	    
		$time = 5*60;
		$files = glob('api/*.xlsx');
		foreach($files as $file)
		{
			if(is_file($file))
			{
				if(time() - filemtime($file) > $time) unlink($file);				 
			}
		}
	
	}
}
?>