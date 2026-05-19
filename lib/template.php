<?php

class Template {

    var $vars = array();

    function assign($key, $value) {
        $this->vars[$key] = $value;
    }

    function render($file) {

        $output = implode("", file($file));

        reset($this->vars);

        while (list($key, $value) = each($this->vars)) {
            $output = str_replace("{{".$key."}}", $value, $output);
        }

        return $output;
    }
}

?>
