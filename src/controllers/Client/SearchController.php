<?php

namespace src\Controllers\Client;

use src\models\client\SearchModel;


class SearchController
{
    private $searchModel;

    public function __construct()
    {
        $this->searchModel = new SearchModel();
    }

    public function search()
    {
        if (isset($_POST['search']) && !empty($_POST['search']) ) {
            $keyword = $_POST['search'];
            $results = $this->searchModel->search($keyword);
            include 'Src/views/client/home/search_results.php';
        } else {
            header('location: /?url=home');   
        }
    }
}
