<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// AUTH_Controller expects every module controller to provide this model.
class M_admin extends CI_Model
{
    public function select($id = '')
    {
        if ($id !== '') {
            $this->db->where('id', $id);
        }

        return $this->db->get('admin')->row();
    }
}
