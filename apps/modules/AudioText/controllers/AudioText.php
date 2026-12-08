<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class AudioText extends AUTH_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $data = array(
            'userdata' => $this->userdata,
            'judul' => 'Audio ke Text',
            'page' => 'audio-ke-text'
        );

        $ajax = ($this->input->post('status_link') === 'ajax');
        if (!$ajax) {
            $this->load->view('Dashboard/layouts/header', $data);
        }
        $this->load->view('AudioText/audio_ke_text', $data);
        if (!$ajax) {
            $this->load->view('Dashboard/layouts/footer', $data);
        }
    }
}
