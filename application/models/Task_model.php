<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Task_model extends CI_Model {
 public function all(){return $this->db->order_by('created_at','DESC')->get('tasks')->result_array();}
 public function find($id){return $this->db->get_where('tasks',['id'=>(int)$id])->row_array();}
 public function create($data){$this->db->insert('tasks',$data);return $this->db->insert_id();}
 public function set_status($id,$status){return $this->db->where('id',(int)$id)->update('tasks',['status'=>$status]);}
 public function remove($id){return $this->db->where('id',(int)$id)->delete('tasks');}
}
