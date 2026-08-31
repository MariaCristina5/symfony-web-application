<?php

namespace App\Controller;

use App\Library\Book;
use App\Library\EBook;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DemoAppController extends AbstractController
{
    #[Route('/demo/app', name: 'app_demo_app')]
    public function index(): Response
    {
        $book = new Book("Ion", "Liviu Rebreanu", 300);
        $ebook = new EBook("Morometii", "Marin Preda", "PDF");

        return $this->render('demo_app/index.html.twig', [
            'bookDescription' => $book->getDescription(),
            'ebookDescription' => $ebook->getDescription(),
        ]);
    }
}