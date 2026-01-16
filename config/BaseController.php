<?php

class BaseController {
    protected function redirect($url) {
        header("Location: $url");
        exit;
    }
}
?>