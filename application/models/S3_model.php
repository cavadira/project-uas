<?php defined('BASEPATH') OR exit('No direct script access allowed');
use Aws\S3\S3Client;
class S3_model extends CI_Model {
 private $s3,$bucket,$prefix;
 public function __construct(){parent::__construct();$this->bucket=getenv('AWS_S3_BUCKET')?:'orbitask-tasks';$this->prefix=trim(getenv('AWS_S3_PREFIX')?:'tugas-mahasiswa','/').'/';$this->s3=new S3Client(['version'=>'latest','region'=>getenv('AWS_REGION')?:'ap-southeast-1','endpoint'=>getenv('AWS_ENDPOINT')?:'http://127.0.0.1:9000','use_path_style_endpoint'=>true,'credentials'=>['key'=>getenv('AWS_ACCESS_KEY_ID')?:'minioadmin','secret'=>getenv('AWS_SECRET_ACCESS_KEY')?:'minioadmin123']]);}
 public function upload($tmp,$name,$mime){$safe=preg_replace('/[^A-Za-z0-9._-]/','_',basename($name));$key=$this->prefix.date('Y/m/').bin2hex(random_bytes(6)).'_'.$safe;$this->s3->putObject(['Bucket'=>$this->bucket,'Key'=>$key,'SourceFile'=>$tmp,'ContentType'=>$mime,'Metadata'=>['original-name'=>rawurlencode($name)]]);return $key;}
 public function download($key){$this->guard($key);return $this->s3->getObject(['Bucket'=>$this->bucket,'Key'=>$key]);}
 public function remove($key){$this->guard($key);return $this->s3->deleteObject(['Bucket'=>$this->bucket,'Key'=>$key]);}
 private function guard($key){if(strpos($key,$this->prefix)!==0||strpos($key,'..')!==false)throw new InvalidArgumentException('Object key tidak valid.');}
}
