<?php
    class Notes_model extends CI_Model {
        public function __construct() {
            $this->load->database();
        }

        public function get_notes($slug=FALSE) {
            if($slug === FALSE) {
                $query = $this->db->get('notes');
                return $query->result_array();
            }
            $query = $this->db->get_where('notes', array('slug'=>$slug));
            return $query->row_array();
        }
    }
?>