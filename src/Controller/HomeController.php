<?php

namespace App\Controller;

use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController
{

    #[Route('/show')]
    public function show()
    {
        return new Response("hello 3a53");
    }
}
