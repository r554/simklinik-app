<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class M_sidebar extends CI_Model {

    //VIEW LEFT MENU
    function left_menu() {
        $query = "select * from tbl_menu where parent = '' order by urutan";
        $data = $this->db->query($query);
        return $data;
    }

    function left_menu_child($id) {
        $query = "select * from tbl_menu where parent = '" . $id . "' order by urutan";
        $data = $this->db->query($query);
        return $data;
    }

        // ACCESS CONTROL LIST (action: view, add, edit, del)
    function access($action, $menucode) {
        $allowed_actions = array('view', 'add', 'edit', 'del');
        if (!in_array($action, $allowed_actions, true)) {
            return (object) array('menuview' => 0);
        }

        $group_id = (int) $this->session->userdata('grup_id');
        $query = "SELECT CASE
                    WHEN EXISTS (
                        SELECT 1 FROM grup g
                        WHERE g.grup_id = ?
                        AND LOWER(REPLACE(g.nama_grup, ' ', '')) = 'superadmin'
                    ) OR EXISTS (
                        SELECT 1 FROM menu_akses a
                        INNER JOIN tbl_menu b ON a.id_menu = b.id_menu
                        WHERE b.kode_menu = ?
                        AND a.grup_id = ?
                        AND a." . $action . " = 1
                    ) THEN 1 ELSE 0 END AS menuview";
        return $this->db->query($query, array($group_id, $menucode, $group_id))->row();
    }

}
