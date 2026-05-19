<?php

class PagesController extends BaseController {

    function PagesController() {
        parent::BaseController();
    }

    // Házirend
    function manual() {
        global $config;
        $this->template->assign('site_title',  e($config['site_title']));
        $this->template->assign('manual_html', nl2br(e($config['manual_text'])));
        $this->render('manual');
    }
}

?>
