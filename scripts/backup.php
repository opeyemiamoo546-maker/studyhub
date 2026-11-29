<?php
declare(strict_types=1);
if(PHP_SAPI!=='cli'){http_response_code(404);exit("Not found\n");}
$root=dirname(__DIR__);$configFile=$root.'/config/config.php';
if(!is_file($configFile)){fwrite(STDERR,"Missing private config/config.php\n");exit(1);}
$config=require $configFile;
$dsn='mysql:host='.$config['db']['host'].';dbname='.$config['db']['name'].';charset='.($config['db']['charset']??'utf8mb4');
$pdo=new PDO($dsn,$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);
$dir=$root.'/storage/backups';if(!is_dir($dir)&&!mkdir($dir,0700,true)&&!is_dir($dir))throw new RuntimeException('Cannot create backup directory.');
@chmod($dir,0700);
$file=$dir.'/schoolpilot-'.date('Ymd-His').'.sql.gz';$out=gzopen($file,'wb9');if(!$out)throw new RuntimeException('Cannot create compressed backup.');
$write=static function(string $line)use($out):void{if(gzwrite($out,$line)===false)throw new RuntimeException('Backup write failed.');};
try{
 $write("-- SchoolPilot database backup generated ".date(DATE_ATOM)."\nSET FOREIGN_KEY_CHECKS=0;\n");
 $tables=$pdo->query("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")->fetchAll(PDO::FETCH_NUM);
 foreach($tables as $item){$table=(string)$item[0];$quoted=chr(96).str_replace(chr(96),chr(96).chr(96),$table).chr(96);$create=$pdo->query('SHOW CREATE TABLE '.$quoted)->fetch(PDO::FETCH_NUM);$write("\nDROP TABLE IF EXISTS ".$quoted.";\n".$create[1].";\n");
  $query=$pdo->query('SELECT * FROM '.$quoted);while($row=$query->fetch(PDO::FETCH_ASSOC)){$columns=array_map(static fn($k)=>chr(96).str_replace(chr(96),chr(96).chr(96),$k).chr(96),array_keys($row));$values=[];foreach($row as $value)$values[]=$value===null?'NULL':$pdo->quote((string)$value);$write('INSERT INTO '.$quoted.' ('.implode(',',$columns).') VALUES ('.implode(',',$values).");\n");}
 }
 $write("\nSET FOREIGN_KEY_CHECKS=1;\n");gzclose($out);@chmod($file,0600);
 $files=glob($dir.'/schoolpilot-*.sql.gz')?:[];usort($files,static fn($a,$b)=>filemtime($b)<=>filemtime($a));foreach(array_slice($files,14) as $old)@unlink($old);
 echo "Backup created: ".$file."\n";
}catch(Throwable $e){gzclose($out);@unlink($file);fwrite(STDERR,"Backup failed: ".$e->getMessage()."\n");exit(1);}
