<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class OrdersController extends AbstractController
{
    #[Route('/orders', name: 'orders')]
    public function index(): Response
    {
        // Temporary static orders
        $orders = [
            ['id' => 1023, 'customer' => 'Maria Lopez', 'design' => 'Summer Dri-Fit Shirt', 'qty' => 25, 'priority' => 'RUSH', 'status' => 'Pending'],
            ['id' => 1024, 'customer' => 'Juan Dela Cruz', 'design' => 'Family Reunion Mug', 'qty' => 10, 'priority' => 'Normal', 'status' => 'Printing'],
        ];

        return $this->render('orders/index.html.twig', [
            'orders' => $orders,
        ]);
    }

    #[Route('/orders/{id}/process', name: 'order_process')]
    public function process(int $id): Response
    {
        // Temporary success message
        $this->addFlash('success', "Order #$id is now being processed ⚙️");
        return $this->redirectToRoute('orders');
    }

    #[Route('/orders/{id}/done', name: 'order_done')]
    public function done(int $id): Response
    {
        // Temporary success message
        $this->addFlash('success', "Order #$id marked as Completed ✅");
        return $this->redirectToRoute('orders');
    }

    #[Route('/orders/{id}/view', name: 'order_view')]
    public function view(int $id): Response
    {
        // Temporary simple view (for now)
        return $this->render('orders/view.html.twig', [
            'order_id' => $id,
        ]);
    }
}
