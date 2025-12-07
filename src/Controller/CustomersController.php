<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CustomersController extends AbstractController
{
    // ===== CUSTOMER LIST PAGE =====
    #[Route('/customers', name: 'app_customers')]
    public function index(): Response
    {
        $customers = [
            [
                'id' => 1,
                'name' => 'Maria Lopez',
                'email' => 'maria.lopez@gmail.com',
                'phone' => '09123456789',
                'address' => 'Dumaguete City, Negros Oriental',
                'lastOrder' => '2025-09-28',
                'orders' => [
                    ['id' => 1023, 'product' => 'Summer Dri-Fit Shirt', 'quantity' => 25, 'price' => 280],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@yahoo.com',
                'phone' => '09234567890',
                'address' => 'Tampi, San Jose, Negros Oriental',
                'lastOrder' => '2025-10-02',
                'orders' => [
                    ['id' => 1024, 'product' => 'Family Reunion Mug', 'quantity' => 10, 'price' => 150],
                ],
            ],
        ];

        return $this->render('customers/index.html.twig', [
            'customers' => $customers,
            'customer' => null,
        ]);
    }

    // ===== CUSTOMER DETAIL VIEW =====
    #[Route('/customers/view/{id}', name: 'customer_view')]
    public function view(int $id): Response
    {
        $customers = [
            [
                'id' => 1,
                'name' => 'Maria Lopez',
                'email' => 'maria.lopez@gmail.com',
                'phone' => '09123456789',
                'address' => 'Dumaguete City, Negros Oriental',
                'lastOrder' => '2025-09-28',
                'orders' => [
                    ['id' => 1023, 'product' => 'Summer Dri-Fit Shirt', 'quantity' => 25, 'price' => 280],
                ],
            ],
            [
                'id' => 2,
                'name' => 'Juan Dela Cruz',
                'email' => 'juan.delacruz@yahoo.com',
                'phone' => '09234567890',
                'address' => 'Tampi, San Jose, Negros Oriental',
                'lastOrder' => '2025-10-02',
                'orders' => [
                    ['id' => 1024, 'product' => 'Family Reunion Mug', 'quantity' => 10, 'price' => 150],
                ],
            ],
        ];

        // Find the matching customer
        $customer = null;
        foreach ($customers as $c) {
            if ($c['id'] == $id) {
                $customer = $c;
                break;
            }
        }

        if (!$customer) {
            throw $this->createNotFoundException('Customer not found.');
        }

        return $this->render('customers/index.html.twig', [
            'customers' => null,
            'customer' => $customer,
        ]);
    }
}
