<?php

declare(strict_types = 1);

namespace App\Controller;

use App\Repository\ClientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;

class GetClientsByCompanyAction extends AbstractController
{

    public function __invoke(ClientRepository $clientRepository)
    {
        return $clientRepository->findByClientsFiled();
    }

}
