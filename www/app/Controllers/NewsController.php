<?php
namespace App\Controllers;

use App\Models\News;
use PDO;

class NewsController extends Controller
{
    public $newsModel;
    public $perPage = 4;

    public function list($page = 1)
    {
        $this->newsModel = new News;
        if ($page < 1) $page = 1;
        
        $latestNews = $this->newsModel->getLatestRow();
        if (!$latestNews) {
            $this->error();
            exit;
        }
        $offset = ($page - 1) * $this->perPage;
        
        $allNews = $this->newsModel->getRows($offset, $this->perPage);
        if (!$allNews) {
            $this->error();
            exit;
        }
        $newsCount = $this->newsModel->getCount();
        $pagesCount = ceil(($newsCount['total']) / $this->perPage);

        $style = "/assets/style/style.css";
        $title = "Galaxy news";
        
        return $this -> render('news/list', [
            'title' => $title, 
            'style' => $style,
            'latestNews' => $latestNews,
            'allNews' => $allNews,
            'currentPage' => $page,
            'pagesCount' => $pagesCount,
            'newsCount' => $newsCount
        ]);
    }
    
    public function details($id)
    {
        $this->newsModel = new News;
        $news = $this->newsModel->getById((int)$id);

        if (!$news) {
            $this->error();
            exit;
        }

        $style = "/assets/style/style more.css";
        $title = "Galaxy news details";
        
        return  $this->render('news/details', [
            'title' => $title,
            'news' => $news,
            'style' => $style
        ]);
    }
}