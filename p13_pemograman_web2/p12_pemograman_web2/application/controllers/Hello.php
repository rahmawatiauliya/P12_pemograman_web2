<?php

class Hello extends CI_Controller {



    public function index() {
        $this->load->view('hello');
    }

    public function about() {
       $this->load->view('about');
    }
}