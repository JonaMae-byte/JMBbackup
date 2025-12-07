<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class TransactionReportController extends AbstractController
{
    #[Route('/transaction/report', name: 'app_transaction_report')]
    public function index(): Response
    {
        return $this->render('transaction_report/index.html.twig', [
            'controller_name' => 'TransactionReportController',
        ]);
    }
}
