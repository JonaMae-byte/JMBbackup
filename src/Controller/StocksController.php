<?php

namespace App\Controller;

use App\Entity\Stocks;
use App\Entity\ActivityLog;
use App\Form\StocksType;
use App\Repository\StocksRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/stocks')]
class StocksController extends AbstractController
{
    #[Route('/', name: 'app_stocks_index')]
    public function index(StocksRepository $stocksRepository): Response
    {
        return $this->render('stocks/index.html.twig', [
            'stocks' => $stocksRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'app_stocks_new')]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $stock = new Stocks();
        $form = $this->createForm(StocksType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $stock->setCreatedAt(new \DateTimeImmutable());
            $stock->setUpdatedAt(new \DateTimeImmutable());
            $entityManager->persist($stock);
            $entityManager->flush(); // generate ID first

            // -------- Activity Log --------
            $log = new ActivityLog();
            $log->setAction("Create Stock");
            $log->setDetails(
                 "New stock added for product: " . $stock->getProduct()->getName() .
                " (ID: " . $stock->getId() . ")"
            );
            $log->setUser(
                $this->getUser()?->getUserIdentifier() ?? "System"
            );

            $log->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($log);
            $entityManager->flush();
            // --------------------------------

            return $this->redirectToRoute('app_stocks_index');
        }

        return $this->render('stocks/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'app_stocks_show', methods: ['GET'])]
    public function show(Stocks $stock): Response
    {
        return $this->render('stocks/show.html.twig', [
            'stock' => $stock,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_stocks_edit')]
    public function edit(Request $request, Stocks $stock, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(StocksType::class, $stock);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $stock->setUpdatedAt(new \DateTimeImmutable());

            // -------- Activity Log --------
            $log = new ActivityLog();
            $log->setAction("Edit Stock");
            $log->setDetails(
                "Stock updated: " . $stock->getProduct()->getName() .
                " (ID: " . $stock->getId() . ")"
            );
            $log->setUser(
                $this->getUser()?->getUserIdentifier() ?? "System"
            );

            $log->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($log);

            // Save both stock update + log
            $entityManager->flush();
            // --------------------------------

            return $this->redirectToRoute('app_stocks_index');
        }

        return $this->render('stocks/edit.html.twig', [
            'form' => $form->createView(),
            'stock' => $stock,
        ]);
    }

    #[Route('/{id}', name: 'app_stocks_delete', methods: ['POST'])]
    public function delete(Request $request, Stocks $stock, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$stock->getId(), $request->get('_token'))) {

            // -------- Activity Log BEFORE delete --------
            $log = new ActivityLog();
            $log->setAction("Delete Stock");
            $log->setDetails(
                "Deleted stock: " . $stock->getProduct()->getName() .
                " (ID: " . $stock->getId() . ")"
            );
            $log->setUser(
                $this->getUser()?->getUserIdentifier() ?? "System"
            );

            $log->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($log);
            // --------------------------------------------

            // Delete stock
            $entityManager->remove($stock);

            // Single flush (log + delete)
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_stocks_index');
    }
}
