<?php
class Notes extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('notes_model');
        $this->load->helper('url_helper');
    }

    public function index() {
        $data['notes'] = $this->notes_model->get_notes();
        $data['title'] = 'My Notes';

        $this->load->view('templates/header', $data);
        $this->load->view('notes/index', $data);
        $this->load->view('templates/footer');
    }

    public function view($slug=NULL) {
        $data['note'] = $this->notes_model->get_notes($slug);
        if(empty($data['note'])) {
            show_404();
        }
        $data['title'] = $data['note']['title'];
        $this->load->view('templates/header', $data);
        $this->load->view('notes/view', $data);
        $this->load->view('templates/footer');
    }
}

?>