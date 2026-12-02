<?php
namespace App\Controller;
use App\Model\Page;
use View;
class ErrorController
{
    public function __construct(private Page $page) {}

    public function notFound(): void
    {
        http_response_code(404);
        View::render('404', ['title' => 'Страница не найдена', 'shop' => $this->page->load()]);
    }
}
