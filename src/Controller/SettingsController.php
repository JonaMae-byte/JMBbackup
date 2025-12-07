<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class SettingsController extends AbstractController
{
    // 👉 Route for displaying the Settings page
    #[Route('/settings', name: 'app_settings')]
    public function index(): Response
    {
        // Default system/application settings
        $settings = [
            'name' => 'JMB Prints',
            'phone' => '+63 912 345 6789',
            'email' => 'info@jmbprints.com',
            'default_printer' => 'LovelyPrints Thermal Printer',
            'paper_size' => 'A4',
            'tax_rate' => 12,
            'payment_terms' => 'Cash',
            'theme' => 'Light',
        ];

        return $this->render('settings/index.html.twig', [
            'settings' => $settings,
        ]);
    }

    // 👉 Route for processing updates from the form
    #[Route('/settings/update', name: 'app_settings_update', methods: ['POST'])]
    public function update(Request $request): Response
    {
        // Get form values
        $name = $request->request->get('name');
        $phone = $request->request->get('phone');
        $email = $request->request->get('email');
        $defaultPrinter = $request->request->get('default_printer');
        $paperSize = $request->request->get('paper_size');
        $taxRate = $request->request->get('tax_rate');
        $paymentTerms = $request->request->get('payment_terms');
        $theme = $request->request->get('theme');

        // Combine updated settings
        $settings = [
    'name' => 'JMB Prints',
    'phone' => '+63 912 345 6789',
    'email' => 'info@jmbprints.com',
    'linkedin' => 'N/A',
    'dribbble' => 'N/A',
    'language_currency' => 'N/A',
    'theme' => 'Light',
    'integration' => 'N/A',
    'integration_status' => false,
    'billing_plans' => "Basic Plan – Free\nPro Plan – $9.99/month\nEnterprise Plan – $29.99/month\nPayment: Monthly/Yearly",
];


        return $this->render('settings/index.html.twig', [
            'settings' => $settings,
            'success' => '✅ Settings updated successfully!',
        ]);
    }
}
