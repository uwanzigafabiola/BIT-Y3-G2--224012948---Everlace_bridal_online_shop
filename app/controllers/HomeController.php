<?php
declare(strict_types=1);

class HomeController extends Controller
{
    public function index(): void
    {
        $featured = array_slice(Dress::search('', '', '', true), 0, 4);
        $this->view('home/index', ['title' => 'Home', 'featured' => $featured]);
    }
}
